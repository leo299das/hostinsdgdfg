<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Expense;
use App\Models\Invoice;
use App\Services\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KharchifyController extends Controller
{
    private array $categories = [
        'Dedicated Nodes', 'Network & DDoS', 'Domains & SSL', 'Marketing & Ads',
        'Staff & Payouts', 'Software & Tools', 'Refunds', 'Misc Operations',
    ];

    public function index(Request $request)
    {
        $month = $request->query('month', now()->format('Y-m'));
        $categoryFilter = $request->query('category', '');

        $monthDate = \Carbon\Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $monthStart = $monthDate->toDateString();
        $monthEnd = $monthDate->copy()->endOfMonth()->toDateString();

        $monthlyRevenue = (float) Invoice::where('status', 'paid')
            ->whereBetween('paid_at', [$monthDate, $monthDate->copy()->endOfMonth()])
            ->sum('amount');

        $query = Expense::with('user')->whereBetween('expense_date', [$monthStart, $monthEnd])->latest('expense_date');
        if ($categoryFilter !== '') {
            $query->where('category', $categoryFilter);
        }
        $expenses = $query->get();
        $totalSpent = (float) Expense::whereBetween('expense_date', [$monthStart, $monthEnd])->sum('amount');

        $budgets = Budget::where('month', $month)->pluck('limit_amount', 'category');
        $totalBudget = (float) $budgets->sum();
        $utilization = $totalBudget > 0 ? min(100, round(($totalSpent / $totalBudget) * 100)) : 0;
        $netProfit = $monthlyRevenue - $totalSpent;

        $categorySummary = [];
        foreach ($this->categories as $cat) {
            $spent = (float) Expense::where('category', $cat)->whereBetween('expense_date', [$monthStart, $monthEnd])->sum('amount');
            $limit = (float) ($budgets[$cat] ?? 0);
            $pct = $limit > 0 ? min(100, round(($spent / $limit) * 100)) : ($spent > 0 ? 100 : 0);
            $categorySummary[] = [
                'category' => $cat,
                'spent' => $spent,
                'limit' => $limit,
                'pct' => $pct,
                'over' => $limit > 0 && $spent > $limit,
            ];
        }

        // 6-month trend
        $trend = [];
        $maxTrend = 1;
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i)->startOfMonth();
            $mEnd = $m->copy()->endOfMonth();
            $rev = (float) Invoice::where('status', 'paid')->whereBetween('paid_at', [$m, $mEnd])->sum('amount');
            $exp = (float) Expense::whereBetween('expense_date', [$m->toDateString(), $mEnd->toDateString()])->sum('amount');
            $maxTrend = max($maxTrend, $rev, $exp);
            $trend[] = ['label' => $m->format('M Y'), 'revenue' => $rev, 'expense' => $exp];
        }

        return view('admin.kharchify', [
            'categories' => $this->categories,
            'month' => $month,
            'categoryFilter' => $categoryFilter,
            'monthlyRevenue' => $monthlyRevenue,
            'totalSpent' => $totalSpent,
            'totalBudget' => $totalBudget,
            'utilization' => $utilization,
            'netProfit' => $netProfit,
            'expenses' => $expenses,
            'categorySummary' => $categorySummary,
            'trend' => $trend,
            'maxTrend' => $maxTrend,
        ]);
    }

    public function storeExpense(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:160',
            'category' => 'required|string|max:80',
            'amount' => 'required|numeric|min:1',
            'expense_date' => 'required|date',
            'vendor' => 'nullable|string|max:120',
            'payment_method' => 'nullable|string|max:80',
            'notes' => 'nullable|string|max:500',
        ]);
        $data['user_id'] = Auth::id();
        $exp = Expense::create($data);
        Audit::log('kharchify.expense_added', $exp->title, "₹{$exp->amount} ({$exp->category})");
        return back()->with('success', 'Expense logged to Kharchify.');
    }

    public function deleteExpense(Expense $expense)
    {
        Audit::log('kharchify.expense_deleted', $expense->title, "₹{$expense->amount}");
        $expense->delete();
        return back()->with('success', 'Expense removed.');
    }

    public function saveBudget(Request $request)
    {
        $data = $request->validate([
            'category' => 'required|string|max:80',
            'month' => 'required|date_format:Y-m',
            'limit_amount' => 'required|numeric|min:0',
        ]);
        Budget::updateOrCreate(
            ['category' => $data['category'], 'month' => $data['month']],
            ['limit_amount' => $data['limit_amount']]
        );
        Audit::log('kharchify.budget_updated', $data['category'], "{$data['month']}: ₹{$data['limit_amount']}");
        return back()->with('success', 'Category budget cap updated.');
    }

    public function exportCsv(Request $request)
    {
        $month = $request->query('month', now()->format('Y-m'));
        $monthDate = \Carbon\Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $expenses = Expense::whereBetween('expense_date', [$monthDate->toDateString(), $monthDate->copy()->endOfMonth()->toDateString()])
            ->orderBy('expense_date')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"kharchify-{$month}.csv\"",
        ];
        return response()->stream(function () use ($expenses) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'Title', 'Category', 'Amount (INR)', 'Vendor', 'Method', 'Notes']);
            foreach ($expenses as $e) {
                fputcsv($out, [$e->expense_date->toDateString(), $e->title, $e->category, $e->amount, $e->vendor, $e->payment_method, $e->notes]);
            }
            fclose($out);
        }, 200, $headers);
    }
}
