<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Service;
use App\Models\WalletTransaction;
use App\Services\Audit;
use App\Services\DiscordWebhook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    public function configure(Plan $plan)
    {
        abort_unless($plan->is_active, 404);
        if ($plan->requires_quote) {
            return redirect()->route('tickets.create', [
                'department' => 'Sales',
                'subject' => 'Custom Quote Request: ' . $plan->name,
            ]);
        }
        $plan->load('category');
        return view('store.configure', compact('plan'));
    }

    public function addToCart(Request $request, Plan $plan)
    {
        abort_unless($plan->is_active && !$plan->requires_quote, 404);
        $data = $request->validate([
            'hostname' => 'required|string|max:120',
            'billing_cycle' => 'required|in:monthly,quarterly,yearly',
            'location' => 'required|string|max:80',
            'software_os' => 'required|string|max:80',
        ]);

        $cart = session('mx_cart', []);
        $key = Str::random(10);
        $cart[$key] = [
            'plan_id' => $plan->id,
            'plan_name' => $plan->name,
            'hostname' => $data['hostname'],
            'billing_cycle' => $data['billing_cycle'],
            'location' => $data['location'],
            'software_os' => $data['software_os'],
            'price' => $plan->priceForCycle($data['billing_cycle']),
        ];
        session(['mx_cart' => $cart]);

        return redirect()->route('cart.index')->with('success', $plan->name . ' added to your order cart.');
    }

    public function cart()
    {
        $cart = session('mx_cart', []);
        $subtotal = collect($cart)->sum('price');
        $couponCode = session('mx_coupon');
        $coupon = null;
        $discount = 0;

        if ($couponCode) {
            $c = Coupon::where('code', $couponCode)->first();
            if ($c && $c->isValidFor($subtotal)) {
                $coupon = $c;
                $discount = $c->discountFor($subtotal);
            } else {
                session()->forget('mx_coupon');
            }
        }
        $total = max(0, round($subtotal - $discount, 2));

        return view('store.cart', compact('cart', 'subtotal', 'coupon', 'discount', 'total'));
    }

    public function applyCoupon(Request $request)
    {
        $data = $request->validate(['code' => 'required|string|max:40']);
        $code = strtoupper(trim($data['code']));
        $subtotal = collect(session('mx_cart', []))->sum('price');
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon || !$coupon->isValidFor($subtotal)) {
            return back()->with('error', 'Promo code is invalid, expired, or does not meet the minimum order amount.');
        }

        session(['mx_coupon' => $coupon->code]);
        return back()->with('success', "Coupon {$coupon->code} applied!");
    }

    public function removeCoupon()
    {
        session()->forget('mx_coupon');
        return back()->with('success', 'Promo code removed.');
    }

    public function removeFromCart(string $key)
    {
        $cart = session('mx_cart', []);
        unset($cart[$key]);
        session(['mx_cart' => $cart]);
        return back()->with('success', 'Item removed from cart.');
    }

    public function checkout(Request $request)
    {
        if (\App\Models\Setting::getValue('coming_soon_mode', '1') === '1') {
            return redirect()->route('creators')->with('error', 'Mine X Hosting is launching soon! Ordering is paused right now — join the early access waitlist or Creator Engagement program.');
        }

        $cart = session('mx_cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $data = $request->validate([
            'payment_method' => 'required|string|max:60',
            'notes' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();
        $subtotal = collect($cart)->sum('price');
        $coupon = null;
        $discount = 0;

        if ($code = session('mx_coupon')) {
            $c = Coupon::where('code', $code)->first();
            if ($c && $c->isValidFor($subtotal)) {
                $coupon = $c;
                $discount = $c->discountFor($subtotal);
            }
        }
        $total = max(0, round($subtotal - $discount, 2));

        $payWithWallet = $data['payment_method'] === 'Wallet Balance';
        if ($payWithWallet && (float) $user->wallet_balance < $total) {
            return back()->with('error', 'Insufficient wallet balance. Choose FamPay (UPI) or top up your wallet first.');
        }

        $invoice = DB::transaction(function () use ($user, $cart, $subtotal, $discount, $total, $coupon, $data, $payWithWallet) {
            $order = Order::create([
                'order_number' => 'MX-ORD-' . strtoupper(Str::random(6)),
                'user_id' => $user->id,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'coupon_code' => $coupon?->code,
                'total' => $total,
                'status' => $payWithWallet ? 'active' : 'pending',
                'payment_method' => $data['payment_method'],
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($cart as $item) {
                Service::create([
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'plan_id' => $item['plan_id'],
                    'name' => $item['hostname'],
                    'billing_cycle' => $item['billing_cycle'],
                    'location' => $item['location'],
                    'software_os' => $item['software_os'],
                    'price_recurring' => $item['price'],
                    'status' => 'pending', // Admin manually provisions in Pterodactyl
                ]);
            }

            if ($coupon) {
                $coupon->increment('used_count');
            }

            $inv = Invoice::create([
                'invoice_number' => 'MX-INV-' . strtoupper(Str::random(6)),
                'user_id' => $user->id,
                'order_id' => $order->id,
                'invoice_type' => 'order',
                'amount' => $total,
                'status' => $payWithWallet ? 'paid' : 'unpaid',
                'payment_method' => $data['payment_method'],
                'payment_reference' => $payWithWallet ? 'WALLET-' . strtoupper(Str::random(8)) : null,
                'due_date' => now()->addDays(2)->toDateString(),
                'paid_at' => $payWithWallet ? now() : null,
            ]);

            if ($payWithWallet) {
                $user->decrement('wallet_balance', $total);
                WalletTransaction::create([
                    'user_id' => $user->id,
                    'type' => 'debit',
                    'amount' => $total,
                    'description' => 'Order Payment (' . $order->order_number . ')',
                    'reference' => $inv->invoice_number,
                ]);
            }

            return $inv;
        });

        session()->forget(['mx_cart', 'mx_coupon']);
        Audit::log('order.created', $invoice->invoice_number, "Total ₹{$total} via {$data['payment_method']}");
        DiscordWebhook::send('New Order Placed', "Client: **{$user->name}**\nInvoice: **{$invoice->invoice_number}**\nTotal: **₹{$total}** ({$data['payment_method']})");

        return redirect()->route('invoices.show', $invoice)->with('success', $payWithWallet
            ? 'Paid instantly from Wallet! Our team will manually create your server in Pterodactyl shortly.'
            : 'Order placed! Complete payment using FamPay / UPI QR below.');
    }
}
