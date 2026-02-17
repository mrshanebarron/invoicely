@extends('layouts.app')
@section('title', $invoice->invoice_number)
@section('header')
    <div class="flex items-center gap-2 text-sm">
        <a href="{{ route('invoices.index') }}" class="text-zinc-500 hover:text-zinc-300">Invoices</a>
        <svg class="w-4 h-4 text-zinc-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="font-semibold text-white">{{ $invoice->invoice_number }}</span>
    </div>
@endsection

@section('content')
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            {{-- Invoice Preview --}}
            <div class="bg-zinc-900/50 border border-white/5 rounded-xl">
                <div class="px-6 py-4 border-b border-white/5 flex items-center justify-between">
                    <h2 class="font-semibold text-white">Invoice Details</h2>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $invoice->status_color }}">{{ ucfirst($invoice->status) }}</span>
                </div>
                <div class="p-6">
                    <div class="grid md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <span class="text-xs text-zinc-600 uppercase tracking-wider">Bill To</span>
                            <p class="text-white font-medium mt-1">{{ $invoice->client->name }}</p>
                            @if($invoice->client->company)
                                <p class="text-zinc-400 text-sm">{{ $invoice->client->company }}</p>
                            @endif
                            @if($invoice->client->email)
                                <p class="text-zinc-500 text-sm mt-1">{{ $invoice->client->email }}</p>
                            @endif
                            @if($invoice->client->address)
                                <p class="text-zinc-500 text-sm">{{ $invoice->client->address }}</p>
                                <p class="text-zinc-500 text-sm">{{ $invoice->client->city }}, {{ $invoice->client->state }} {{ $invoice->client->zip }}</p>
                            @endif
                        </div>
                        <div class="md:text-right space-y-2">
                            <div>
                                <span class="text-xs text-zinc-600 uppercase tracking-wider">Issue Date</span>
                                <p class="text-zinc-300 mt-1">{{ $invoice->issue_date->format('M d, Y') }}</p>
                            </div>
                            <div>
                                <span class="text-xs text-zinc-600 uppercase tracking-wider">Due Date</span>
                                <p class="mt-1 {{ $invoice->is_overdue ? 'text-red-400 font-medium' : 'text-zinc-300' }}">{{ $invoice->due_date->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Line Items --}}
                    <table class="w-full text-sm mb-6">
                        <thead>
                            <tr class="border-b border-white/10">
                                <th class="text-left py-3 text-xs font-medium text-zinc-500 uppercase">Description</th>
                                <th class="text-right py-3 text-xs font-medium text-zinc-500 uppercase w-20">Qty</th>
                                <th class="text-right py-3 text-xs font-medium text-zinc-500 uppercase w-28">Rate</th>
                                <th class="text-right py-3 text-xs font-medium text-zinc-500 uppercase w-28">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach($invoice->items as $item)
                                <tr>
                                    <td class="py-3 text-zinc-300">{{ $item->description }}</td>
                                    <td class="py-3 text-right text-zinc-400">{{ $item->quantity == intval($item->quantity) ? intval($item->quantity) : $item->quantity }}</td>
                                    <td class="py-3 text-right text-zinc-400">${{ number_format($item->unit_price, 2) }}</td>
                                    <td class="py-3 text-right text-zinc-300 font-medium">${{ number_format($item->amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- Totals --}}
                    <div class="border-t border-white/10 pt-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-zinc-500">Subtotal</span>
                            <span class="text-zinc-300">${{ number_format($invoice->subtotal, 2) }}</span>
                        </div>
                        @if($invoice->tax_rate > 0)
                            <div class="flex justify-between text-sm">
                                <span class="text-zinc-500">Tax ({{ $invoice->tax_rate }}%)</span>
                                <span class="text-zinc-300">${{ number_format($invoice->tax_amount, 2) }}</span>
                            </div>
                        @endif
                        @if($invoice->discount_amount > 0)
                            <div class="flex justify-between text-sm">
                                <span class="text-zinc-500">Discount</span>
                                <span class="text-emerald-400">-${{ number_format($invoice->discount_amount, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-base font-semibold pt-2 border-t border-white/5">
                            <span class="text-white">Total</span>
                            <span class="text-white">${{ number_format($invoice->total, 2) }}</span>
                        </div>
                        @if($invoice->amount_paid > 0 && $invoice->amount_paid < $invoice->total)
                            <div class="flex justify-between text-sm">
                                <span class="text-zinc-500">Paid</span>
                                <span class="text-emerald-400">-${{ number_format($invoice->amount_paid, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-base font-semibold">
                                <span class="text-amber-400">Balance Due</span>
                                <span class="text-amber-400">${{ number_format($invoice->balance_due, 2) }}</span>
                            </div>
                        @endif
                    </div>

                    @if($invoice->notes)
                        <div class="mt-6 pt-4 border-t border-white/5">
                            <span class="text-xs text-zinc-600 uppercase tracking-wider">Notes</span>
                            <p class="text-zinc-400 text-sm mt-1">{{ $invoice->notes }}</p>
                        </div>
                    @endif
                    @if($invoice->terms)
                        <div class="mt-3">
                            <span class="text-xs text-zinc-600 uppercase tracking-wider">Terms</span>
                            <p class="text-zinc-500 text-sm mt-1">{{ $invoice->terms }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Payments --}}
            @if($invoice->payments->count() > 0)
                <div class="bg-zinc-900/50 border border-white/5 rounded-xl">
                    <div class="px-6 py-4 border-b border-white/5">
                        <h2 class="font-semibold text-white">Payment History</h2>
                    </div>
                    <div class="divide-y divide-white/5">
                        @foreach($invoice->payments as $payment)
                            <div class="px-6 py-4 flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-zinc-300 font-medium">${{ number_format($payment->amount, 2) }}</p>
                                    <p class="text-xs text-zinc-500">{{ ucfirst(str_replace('_', ' ', $payment->method)) }} {{ $payment->reference ? '— ' . $payment->reference : '' }}</p>
                                </div>
                                <span class="text-xs text-zinc-500">{{ $payment->payment_date->format('M d, Y') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Actions --}}
            <div class="bg-zinc-900/50 border border-white/5 rounded-xl p-6 space-y-3">
                @if($invoice->status === 'draft')
                    <a href="{{ route('invoices.edit', $invoice) }}" class="block w-full py-2.5 text-center bg-white/5 border border-white/10 hover:bg-white/10 text-zinc-300 text-sm font-medium rounded-lg transition">Edit Invoice</a>
                    <form method="POST" action="{{ route('invoices.send', $invoice) }}">
                        @csrf
                        <button type="submit" class="w-full py-2.5 bg-indigo-500 hover:bg-indigo-400 text-white text-sm font-semibold rounded-lg transition">Send Invoice</button>
                    </form>
                @endif

                @if(in_array($invoice->status, ['sent', 'viewed', 'overdue']))
                    <form method="POST" action="{{ route('invoices.markPaid', $invoice) }}">
                        @csrf
                        <button type="submit" class="w-full py-2.5 bg-emerald-500 hover:bg-emerald-400 text-white text-sm font-semibold rounded-lg transition">Mark as Paid</button>
                    </form>
                @endif

                @if($invoice->status === 'draft')
                    <form method="POST" action="{{ route('invoices.destroy', $invoice) }}" onsubmit="return confirm('Delete this invoice?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full py-2 text-red-400 text-sm font-medium hover:text-red-300 transition">Delete Invoice</button>
                    </form>
                @endif
            </div>

            {{-- Share Link --}}
            @if($invoice->share_token)
                <div class="bg-zinc-900/50 border border-white/5 rounded-xl">
                    <div class="px-6 py-4 border-b border-white/5">
                        <h2 class="font-semibold text-white text-sm">Share Link</h2>
                    </div>
                    <div class="p-4" x-data="{ copied: false }">
                        <p class="text-xs text-zinc-500 mb-2">Send this to your client:</p>
                        <div class="flex items-center gap-2">
                            <input type="text" readonly value="{{ route('invoice.share', $invoice->share_token) }}" class="flex-1 bg-zinc-950/50 border-zinc-800 rounded-lg text-zinc-400 text-xs font-mono py-2">
                            <button @click="navigator.clipboard.writeText('{{ route('invoice.share', $invoice->share_token) }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                    class="px-3 py-2 bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-xs font-medium rounded-lg hover:bg-indigo-500/20 transition">
                                <span x-show="!copied">Copy</span>
                                <span x-show="copied" x-cloak>Copied!</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Record Payment --}}
            @if(!in_array($invoice->status, ['paid', 'cancelled', 'draft']))
                <div class="bg-zinc-900/50 border border-white/5 rounded-xl">
                    <div class="px-6 py-4 border-b border-white/5">
                        <h2 class="font-semibold text-white text-sm">Record Payment</h2>
                    </div>
                    <div class="p-4">
                        <form method="POST" action="{{ route('payments.store', $invoice) }}" class="space-y-3">
                            @csrf
                            <div>
                                <label class="block text-xs text-zinc-500 mb-1">Amount ($)</label>
                                <input type="number" step="0.01" min="0.01" name="amount" value="{{ $invoice->balance_due }}" required class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-xs text-zinc-500 mb-1">Method</label>
                                <select name="method" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-zinc-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="credit_card">Credit Card</option>
                                    <option value="paypal">PayPal</option>
                                    <option value="cash">Cash</option>
                                    <option value="check">Check</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs text-zinc-500 mb-1">Reference</label>
                                <input type="text" name="reference" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Transaction ID">
                            </div>
                            <input type="hidden" name="payment_date" value="{{ now()->format('Y-m-d') }}">
                            <button type="submit" class="w-full py-2 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm font-medium rounded-lg hover:bg-emerald-500/20 transition">Record Payment</button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Timeline --}}
            <div class="bg-zinc-900/50 border border-white/5 rounded-xl">
                <div class="px-6 py-4 border-b border-white/5">
                    <h2 class="font-semibold text-white text-sm">Timeline</h2>
                </div>
                <div class="p-4 space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-zinc-600">Created</span>
                        <span class="text-zinc-400">{{ $invoice->created_at->format('M d, g:ia') }}</span>
                    </div>
                    @if($invoice->sent_at)
                        <div class="flex justify-between">
                            <span class="text-zinc-600">Sent</span>
                            <span class="text-zinc-400">{{ $invoice->sent_at->format('M d, g:ia') }}</span>
                        </div>
                    @endif
                    @if($invoice->viewed_at)
                        <div class="flex justify-between">
                            <span class="text-zinc-600">Viewed</span>
                            <span class="text-zinc-400">{{ $invoice->viewed_at->format('M d, g:ia') }}</span>
                        </div>
                    @endif
                    @if($invoice->paid_at)
                        <div class="flex justify-between">
                            <span class="text-zinc-600">Paid</span>
                            <span class="text-emerald-400">{{ $invoice->paid_at->format('M d, g:ia') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
