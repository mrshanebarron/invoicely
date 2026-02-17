<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $userId = Auth::id();

        $stats = [
            'total_revenue' => Invoice::where('user_id', $userId)->where('status', 'paid')->sum('total'),
            'outstanding' => Invoice::where('user_id', $userId)->whereIn('status', ['sent', 'viewed', 'overdue'])->sum('total')
                - Invoice::where('user_id', $userId)->whereIn('status', ['sent', 'viewed', 'overdue'])->sum('amount_paid'),
            'overdue' => Invoice::where('user_id', $userId)->where('status', 'overdue')->count(),
            'total_invoices' => Invoice::where('user_id', $userId)->count(),
            'total_clients' => Client::where('user_id', $userId)->count(),
            'draft_count' => Invoice::where('user_id', $userId)->where('status', 'draft')->count(),
            'paid_this_month' => Invoice::where('user_id', $userId)
                ->where('status', 'paid')
                ->whereMonth('paid_at', now()->month)
                ->whereYear('paid_at', now()->year)
                ->sum('total'),
        ];

        $recentInvoices = Invoice::where('user_id', $userId)
            ->with('client')
            ->latest()
            ->take(8)
            ->get();

        $overdueInvoices = Invoice::where('user_id', $userId)
            ->whereIn('status', ['sent', 'viewed'])
            ->where('due_date', '<', now())
            ->with('client')
            ->orderBy('due_date')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentInvoices', 'overdueInvoices'));
    }
}
