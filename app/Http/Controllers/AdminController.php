<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Plan;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Ticket;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Services\Audit;
use App\Services\DiscordWebhook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $monthRevenue = (float) Invoice::where('status', 'paid')->whereBetween('paid_at', [$monthStart, $monthEnd])->sum('amount');
        $monthExpense = (float) Expense::whereBetween('expense_date', [$monthStart->toDateString(), $monthEnd->toDateString()])->sum('amount');

        $stats = [
            'revenue' => (float) Invoice::where('status', 'paid')->sum('amount'),
            'month_revenue' => $monthRevenue,
            'month_expense' => $monthExpense,
            'month_profit' => $monthRevenue - $monthExpense,
            'pending_invoices' => Invoice::whereIn('status', ['unpaid', 'verification'])->count(),
            'active_services' => Service::where('status', 'active')->count(),
            'open_tickets' => Ticket::where('status', '!=', 'closed')->count(),
            'clients' => User::where('role', 'client')->count(),
        ];

        $chartLabels = [];
        $chartRevenue = [];
        $chartExpenses = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i)->startOfMonth();
            $mEnd = $m->copy()->endOfMonth();
            $chartLabels[] = $m->format('M Y');
            $chartRevenue[] = (float) Invoice::where('status', 'paid')->whereBetween('paid_at', [$m, $mEnd])->sum('amount');
            $chartExpenses[] = (float) Expense::whereBetween('expense_date', [$m->toDateString(), $mEnd->toDateString()])->sum('amount');
        }

        $serviceStatuses = [
            'Active' => Service::where('status', 'active')->count(),
            'Pending' => Service::where('status', 'pending')->count(),
            'Suspended' => Service::where('status', 'suspended')->count(),
            'Cancelled' => Service::where('status', 'cancelled')->count(),
        ];

        $expenseByCat = Expense::selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        $topPlans = Service::with('plan')
            ->selectRaw('plan_id, COUNT(*) as total')
            ->whereNotNull('plan_id')
            ->groupBy('plan_id')
            ->orderByDesc('total')
            ->take(5)
            ->get()
            ->map(fn ($row) => ['name' => $row->plan->name ?? 'Plan', 'count' => (int) $row->total]);

        $recentInvoices = Invoice::with(['user', 'order'])->latest()->take(6)->get();
        $recentTickets = Ticket::with('user')->latest('last_reply_at')->take(6)->get();
        $recentLogs = AuditLog::with('user')->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'stats', 'chartLabels', 'chartRevenue', 'chartExpenses',
            'serviceStatuses', 'expenseByCat', 'topPlans',
            'recentInvoices', 'recentTickets', 'recentLogs'
        ));
    }

    public function invoices()
    {
        $invoices = Invoice::with(['user', 'order.services.plan'])->latest()->get();
        return view('admin.invoices', compact('invoices'));
    }

    public function approveInvoice(Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return back()->with('success', 'Invoice is already paid.');
        }

        DB::transaction(function () use ($invoice) {
            $invoice->update(['status' => 'paid', 'paid_at' => now()]);
            if ($invoice->invoice_type === 'wallet_topup') {
                $invoice->user->increment('wallet_balance', $invoice->amount);
                WalletTransaction::create([
                    'user_id' => $invoice->user_id,
                    'type' => 'credit',
                    'amount' => $invoice->amount,
                    'description' => 'FamPay / UPI Wallet Top-Up (' . $invoice->invoice_number . ')',
                    'reference' => $invoice->payment_reference ?: $invoice->invoice_number,
                ]);
            } else {
                $invoice->order?->update(['status' => 'active']);
            }
        });

        Audit::log('invoice.approved', $invoice->invoice_number, "₹{$invoice->amount}");
        DiscordWebhook::send('Invoice Approved', "Invoice: **{$invoice->invoice_number}**\nAmount: **₹{$invoice->amount}**");
        return back()->with('success', $invoice->invoice_type === 'wallet_topup'
            ? 'Top-up approved and wallet credited!'
            : 'Invoice marked Paid! Now manually provision the server under Manage Services.');
    }

    public function services()
    {
        $services = Service::with(['user', 'plan', 'order'])->latest()->get();
        return view('admin.services', compact('services'));
    }

    public function updateService(Request $request, Service $service)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,active,suspended,cancelled',
            'panel_url' => 'nullable|string|max:255',
            'panel_username' => 'nullable|string|max:120',
            'server_ip' => 'nullable|string|max:120',
            'server_port' => 'nullable|string|max:20',
            'admin_notes' => 'nullable|string|max:1000',
            'next_due_at' => 'nullable|date',
        ]);
        $service->update($data);
        Audit::log('service.updated', $service->name, "Status: {$data['status']}");
        return back()->with('success', "Service '{$service->name}' updated with manual Pterodactyl details.");
    }

    public function tickets()
    {
        $tickets = Ticket::with(['user', 'service'])->latest('last_reply_at')->get();
        return view('admin.tickets', compact('tickets'));
    }

    public function plans()
    {
        $plans = Plan::with('category')->orderBy('category_id')->orderBy('sort_order')->get();
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.plans', compact('plans', 'categories'));
    }

    public function storePlan(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:100',
            'cpu' => 'required|string|max:60',
            'ram_gb' => 'required|integer|min:1',
            'storage_gb' => 'required|integer|min:5',
            'storage_type' => 'required|string|max:40',
            'price_monthly' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
            'badge' => 'nullable|string|max:30',
            'is_featured' => 'nullable|boolean',
        ]);
        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(4));
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = true;
        $data['image'] = 'images/server-racks-dark.jpg';
        Plan::create($data);
        Audit::log('plan.created', $data['name'], "₹{$data['price_monthly']}/mo");
        return back()->with('success', 'New hosting plan created.');
    }

    public function togglePlan(Plan $plan)
    {
        $plan->update(['is_active' => !$plan->is_active]);
        Audit::log('plan.toggled', $plan->name, $plan->is_active ? 'active' : 'hidden');
        return back()->with('success', 'Plan visibility updated.');
    }

    public function users()
    {
        $users = User::withCount(['services', 'invoices', 'tickets'])->latest()->get();
        return view('admin.users', compact('users'));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $data = $request->validate(['role' => 'required|in:super_admin,finance,support,client']);
        $user->update([
            'role' => $data['role'],
            'is_admin' => $data['role'] === 'super_admin',
        ]);
        Audit::log('user.role_updated', $user->email, "New role: {$data['role']}");
        return back()->with('success', "Role updated for {$user->name}.");
    }

    public function coupons()
    {
        $coupons = Coupon::latest()->get();
        return view('admin.coupons', compact('coupons'));
    }

    public function storeCoupon(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:40|unique:coupons,code',
            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:1',
            'min_order' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
        ]);
        $data['code'] = strtoupper(trim($data['code']));
        $data['min_order'] = $data['min_order'] ?? 0;
        $data['is_active'] = true;
        Coupon::create($data);
        Audit::log('coupon.created', $data['code'], "{$data['type']} {$data['value']}");
        return back()->with('success', 'Promo code created.');
    }

    public function deleteCoupon(Coupon $coupon)
    {
        Audit::log('coupon.deleted', $coupon->code);
        $coupon->delete();
        return back()->with('success', 'Promo code deleted.');
    }

    public function settings()
    {
        $settings = [
            'coming_soon_mode' => Setting::getValue('coming_soon_mode', '1'),
            'fampay_upi_id' => Setting::getValue('fampay_upi_id', 'minexhosting@fam'),
            'fampay_payee_name' => Setting::getValue('fampay_payee_name', 'Mine X Hosting'),
            'fampay_note' => Setting::getValue('fampay_note', ''),
            'announcement_active' => Setting::getValue('announcement_active', '0'),
            'announcement_text' => Setting::getValue('announcement_text', ''),
            'discord_webhook_url' => Setting::getValue('discord_webhook_url', ''),
        ];
        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'fampay_upi_id' => 'required|string|max:120',
            'fampay_payee_name' => 'required|string|max:120',
            'fampay_note' => 'nullable|string|max:400',
            'announcement_text' => 'nullable|string|max:240',
            'discord_webhook_url' => 'nullable|url|max:400',
        ]);
        Setting::setValue('coming_soon_mode', $request->boolean('coming_soon_mode') ? '1' : '0');
        Setting::setValue('fampay_upi_id', $data['fampay_upi_id']);
        Setting::setValue('fampay_payee_name', $data['fampay_payee_name']);
        Setting::setValue('fampay_note', $data['fampay_note'] ?? '');
        Setting::setValue('announcement_active', $request->boolean('announcement_active') ? '1' : '0');
        Setting::setValue('announcement_text', $data['announcement_text'] ?? '');
        Setting::setValue('discord_webhook_url', $data['discord_webhook_url'] ?? '');
        Audit::log('settings.updated', 'global', "FamPay UPI: {$data['fampay_upi_id']}");
        return back()->with('success', 'Settings saved successfully.');
    }

    public function auditLogs()
    {
        $logs = AuditLog::with('user')->latest()->take(150)->get();
        return view('admin.audit-logs', compact('logs'));
    }
}
