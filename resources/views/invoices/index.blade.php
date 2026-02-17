@extends('layouts.app')
@section('title', 'Invoices')
@section('header')
    <h1 class="text-lg font-semibold text-white">Invoices</h1>
@endsection
@section('actions')
    <a href="{{ route('invoices.create') }}" class="px-4 py-2 bg-indigo-500 hover:bg-indigo-400 text-white text-sm font-medium rounded-lg transition">New Invoice</a>
@endsection

@section('content')
    <div class="flex items-center gap-2 mb-6 flex-wrap">
        <a href="{{ route('invoices.index') }}"
           class="px-3 py-1.5 rounded-lg text-xs font-medium transition {{ !request('status') ? 'bg-indigo-500 text-white' : 'bg-zinc-900/50 border border-white/5 text-zinc-400 hover:bg-white/5' }}">All</a>
        @foreach(['draft' => 'Draft', 'sent' => 'Sent', 'viewed' => 'Viewed', 'paid' => 'Paid', 'overdue' => 'Overdue', 'cancelled' => 'Cancelled'] as $val => $label)
            <a href="{{ route('invoices.index', ['status' => $val]) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-medium transition {{ request('status') === $val ? 'bg-indigo-500 text-white' : 'bg-zinc-900/50 border border-white/5 text-zinc-400 hover:bg-white/5' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="bg-zinc-900/50 border border-white/5 rounded-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/5">
                        <th class="text-left px-6 py-3 text-xs font-medium text-zinc-500 uppercase tracking-wider">Invoice</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-zinc-500 uppercase tracking-wider">Client</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-zinc-500 uppercase tracking-wider">Issue Date</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-zinc-500 uppercase tracking-wider">Due Date</th>
                        <th class="text-right px-6 py-3 text-xs font-medium text-zinc-500 uppercase tracking-wider">Amount</th>
                        <th class="text-right px-6 py-3 text-xs font-medium text-zinc-500 uppercase tracking-wider">Balance</th>
                        <th class="text-left px-6 py-3 text-xs font-medium text-zinc-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($invoices as $invoice)
                        <tr class="hover:bg-white/[0.02] transition">
                            <td class="px-6 py-4"><a href="{{ route('invoices.show', $invoice) }}" class="font-medium text-indigo-400 hover:text-indigo-300">{{ $invoice->invoice_number }}</a></td>
                            <td class="px-6 py-4">
                                <div class="text-zinc-300">{{ $invoice->client->company ?? $invoice->client->name }}</div>
                                <div class="text-zinc-600 text-xs">{{ $invoice->client->email }}</div>
                            </td>
                            <td class="px-6 py-4 text-zinc-400 text-xs">{{ $invoice->issue_date->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-xs {{ $invoice->is_overdue ? 'text-red-400 font-medium' : 'text-zinc-400' }}">{{ $invoice->due_date->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-right text-zinc-300 font-medium">{{ $invoice->formatted_total }}</td>
                            <td class="px-6 py-4 text-right {{ $invoice->balance_due > 0 ? 'text-amber-400' : 'text-zinc-600' }} font-medium">{{ $invoice->formatted_balance }}</td>
                            <td class="px-6 py-4"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $invoice->status_color }}">{{ ucfirst($invoice->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-12 text-center text-zinc-600">No invoices found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($invoices->hasPages())
            <div class="px-6 py-4 border-t border-white/5">{{ $invoices->links() }}</div>
        @endif
    </div>
@endsection
