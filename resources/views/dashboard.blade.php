@extends('layouts.app')
@section('title', 'Dashboard')
@section('header')
    <h1 class="text-lg font-semibold text-white">Dashboard</h1>
@endsection
@section('actions')
    <a href="{{ route('invoices.create') }}" class="px-4 py-2 bg-indigo-500 hover:bg-indigo-400 text-white text-sm font-medium rounded-lg transition">New Invoice</a>
@endsection

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-zinc-900/50 border border-white/5 rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Revenue</span>
                <div class="w-9 h-9 bg-emerald-500/10 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white">${{ number_format($stats['total_revenue'], 2) }}</p>
            <p class="text-xs text-zinc-600 mt-1">All time</p>
        </div>
        <div class="bg-zinc-900/50 border border-white/5 rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Outstanding</span>
                <div class="w-9 h-9 bg-amber-500/10 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white">${{ number_format($stats['outstanding'], 2) }}</p>
            <p class="text-xs text-zinc-600 mt-1">Awaiting payment</p>
        </div>
        <div class="bg-zinc-900/50 border border-white/5 rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Overdue</span>
                <div class="w-9 h-9 bg-red-500/10 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white">{{ $stats['overdue'] }}</p>
            <p class="text-xs text-zinc-600 mt-1">Need attention</p>
        </div>
        <div class="bg-zinc-900/50 border border-white/5 rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-zinc-500 uppercase tracking-wider">This Month</span>
                <div class="w-9 h-9 bg-indigo-500/10 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white">${{ number_format($stats['paid_this_month'], 2) }}</p>
            <p class="text-xs text-zinc-600 mt-1">{{ now()->format('F Y') }}</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-zinc-900/50 border border-white/5 rounded-xl">
            <div class="px-6 py-4 border-b border-white/5 flex items-center justify-between">
                <h2 class="font-semibold text-white">Recent Invoices</h2>
                <a href="{{ route('invoices.index') }}" class="text-sm text-indigo-400 hover:text-indigo-300 font-medium">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-white/5">
                            <th class="text-left px-6 py-3 text-xs font-medium text-zinc-500 uppercase tracking-wider">Invoice</th>
                            <th class="text-left px-6 py-3 text-xs font-medium text-zinc-500 uppercase tracking-wider">Client</th>
                            <th class="text-left px-6 py-3 text-xs font-medium text-zinc-500 uppercase tracking-wider">Amount</th>
                            <th class="text-left px-6 py-3 text-xs font-medium text-zinc-500 uppercase tracking-wider">Status</th>
                            <th class="text-left px-6 py-3 text-xs font-medium text-zinc-500 uppercase tracking-wider">Due</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($recentInvoices as $invoice)
                            <tr class="hover:bg-white/[0.02] transition">
                                <td class="px-6 py-3"><a href="{{ route('invoices.show', $invoice) }}" class="font-medium text-indigo-400 hover:text-indigo-300">{{ $invoice->invoice_number }}</a></td>
                                <td class="px-6 py-3 text-zinc-300">{{ $invoice->client->company ?? $invoice->client->name }}</td>
                                <td class="px-6 py-3 text-zinc-300 font-medium">{{ $invoice->formatted_total }}</td>
                                <td class="px-6 py-3"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $invoice->status_color }}">{{ ucfirst($invoice->status) }}</span></td>
                                <td class="px-6 py-3 text-zinc-500 text-xs">{{ $invoice->due_date->format('M d') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-12 text-center text-zinc-600">No invoices yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-zinc-900/50 border border-white/5 rounded-xl">
            <div class="px-6 py-4 border-b border-white/5">
                <h2 class="font-semibold text-white">Overdue</h2>
            </div>
            <div class="p-4 space-y-3">
                @forelse($overdueInvoices as $invoice)
                    <a href="{{ route('invoices.show', $invoice) }}" class="block p-3 bg-red-500/5 border border-red-500/10 rounded-lg hover:bg-red-500/10 transition">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm font-medium text-white">{{ $invoice->invoice_number }}</span>
                            <span class="text-sm font-semibold text-red-400">{{ $invoice->formatted_total }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-zinc-500">{{ $invoice->client->company ?? $invoice->client->name }}</span>
                            <span class="text-xs text-red-400/70">{{ $invoice->due_date->diffForHumans() }}</span>
                        </div>
                    </a>
                @empty
                    <div class="py-8 text-center">
                        <div class="w-12 h-12 bg-emerald-500/10 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <p class="text-sm text-zinc-500">All caught up!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
