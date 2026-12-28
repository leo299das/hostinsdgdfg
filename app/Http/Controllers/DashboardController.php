<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Service;
use App\Models\Setting;
use App\Models\WalletTransaction;
use App\Services\Audit;
use App\Services\DiscordWebhook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $stats = [
            'active_services' => $user->services()->where('status', 'active')->count(),
            'pending_services' => $user->services()->where('status', 'pending')->count(),
            'unpaid_invoices' => $user->invoices()->whereIn('status', ['unpaid', 'verification'])->count(),
            'open_tickets' => $user->tickets()->where('status', '!=', 'closed')->count(),
        ];
        $services = $user->services()->with('plan')->latest()->take(5)->get();
        $invoices = $user->invoices()->latest()->take(5)->get();
        $tickets = $user->tickets()->latest('last_reply_at')->take(5)->get();
        return view('dashboard.index', compact('stats', 'services', 'invoices', 'tickets'));
    }

    public function services()
    {
        $services = Auth::user()->services()->with('plan')->latest()->get();
        return view('dashboard.services', compact('services'));
    }

    public function showService(Service $service)
    {
        abort_unless($service->user_id === Auth::id() || Auth::user()->canManageSupport(), 403);
        $service->load(['plan.category', 'order']);
        return view('dashboard.service-show', compact('service'));
    }

    public function invoices()
    {
        $invoices = Auth::user()->invoices()->with('order')->latest()->get();
        return view('dashboard.invoices', compact('invoices'));
    }

    public function showInvoice(Invoice $invoice)
    {
        abort_unless($invoice->user_id === Auth::id() || Auth::user()->canManageFinance(), 403);
        $invoice->load(['user', 'order.services.plan']);

        $fampayUpi = Setting::getValue('fampay_upi_id', 'minexhosting@fam');
        $fampayName = Setting::getValue('fampay_payee_name', 'Mine X Hosting');
        $fampayNote = Setting::getValue('fampay_note', 'Scan the QR or tap Open FamPay / UPI, then enter your 12-digit UTR below.');
        $amount = number_format((float) $invoice->amount, 2, '.', '');
        $upiUri = "upi://pay?pa={$fampayUpi}&pn=" . rawurlencode($fampayName) . "&am={$amount}&cu=INR&tn=" . rawurlencode($invoice->invoice_number);

        return view('dashboard.invoice-show', compact('invoice', 'fampayUpi', 'fampayName', 'fampayNote', 'upiUri'));
    }

    public function submitPayment(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->user_id === Auth::id(), 403);
        if ($invoice->status === 'paid') {
            return back()->with('success', 'This invoice is already paid.');
        }

        $data = $request->validate([
            'payment_method' => 'required|string|max:60',
            'payment_reference' => 'required|string|max:100',
            'payment_proof' => 'nullable|image|max:4096',
        ]);

        $proofPath = $invoice->payment_proof;
        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        $invoice->update([
            'status' => 'verification',
            'payment_method' => $data['payment_method'],
            'payment_reference' => trim($data['payment_reference']),
            'payment_proof' => $proofPath,
        ]);

        Audit::log('invoice.proof_submitted', $invoice->invoice_number, "UTR: {$data['payment_reference']}");
        DiscordWebhook::send('Payment Proof Submitted', "Invoice: **{$invoice->invoice_number}**\nClient: **" . Auth::user()->name . "**\nAmount: **₹{$invoice->amount}**\nUTR: `{$data['payment_reference']}`");

        return back()->with('success', 'Payment proof submitted! Our finance team will verify and activate shortly.');
    }

    public function payWithWallet(Invoice $invoice)
    {
        abort_unless($invoice->user_id === Auth::id(), 403);
        if ($invoice->invoice_type === 'wallet_topup' || $invoice->status === 'paid') {
            return back()->with('error', 'This invoice cannot be paid with wallet balance.');
        }

        $user = Auth::user();
        if ((float) $user->wallet_balance < (float) $invoice->amount) {
            return back()->with('error', 'Insufficient wallet balance.');
        }

        DB::transaction(function () use ($user, $invoice) {
            $user->decrement('wallet_balance', $invoice->amount);
            WalletTransaction::create([
                'user_id' => $user->id,
                'type' => 'debit',
                'amount' => $invoice->amount,
                'description' => 'Invoice Payment (' . $invoice->invoice_number . ')',
                'reference' => $invoice->invoice_number,
            ]);
            $invoice->update([
                'status' => 'paid',
                'payment_method' => 'Wallet Balance',
                'payment_reference' => 'WALLET-' . strtoupper(Str::random(8)),
                'paid_at' => now(),
            ]);
            $invoice->order?->update(['status' => 'active']);
        });

        Audit::log('invoice.wallet_paid', $invoice->invoice_number, "₹{$invoice->amount}");
        return back()->with('success', 'Invoice paid instantly from your wallet balance!');
    }

    public function wallet()
    {
        $user = Auth::user();
        $transactions = $user->walletTransactions()->latest()->get();
        return view('dashboard.wallet', compact('user', 'transactions'));
    }

    public function requestTopup(Request $request)
    {
        $data = $request->validate(['amount' => 'required|numeric|min:10|max:50000']);
        $invoice = Invoice::create([
            'invoice_number' => 'MX-TOP-' . strtoupper(Str::random(6)),
            'user_id' => Auth::id(),
            'invoice_type' => 'wallet_topup',
            'amount' => round((float) $data['amount'], 2),
            'status' => 'unpaid',
            'payment_method' => 'FamPay (UPI)',
            'due_date' => now()->addDays(2)->toDateString(),
        ]);
        Audit::log('wallet.topup_requested', $invoice->invoice_number, "₹{$invoice->amount}");
        return redirect()->route('invoices.show', $invoice)->with('success', 'Top-up invoice created! Pay via FamPay QR to credit your wallet.');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('dashboard.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'nullable|string|max:30',
            'company' => 'nullable|string|max:120',
            'new_password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->name = $data['name'];
        $user->phone = $data['phone'] ?? null;
        $user->company = $data['company'] ?? null;
        if (!empty($data['new_password'])) {
            $user->password = Hash::make($data['new_password']);
        }
        $user->save();

        return back()->with('success', 'Profile updated.');
    }
}
