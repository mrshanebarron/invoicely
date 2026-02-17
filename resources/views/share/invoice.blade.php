<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])
</head>
<body class="antialiased bg-zinc-100 min-h-screen" style="font-family: 'Inter', sans-serif;">
    <div class="max-w-3xl mx-auto py-12 px-4">
        {{-- Header --}}
        <div class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden">
            <div class="bg-zinc-950 text-white px-8 py-6 flex items-center justify-between">
                <div>
                    @if($invoice->user->businessProfile)
                        <h1 class="text-xl font-semibold">{{ $invoice->user->businessProfile->business_name }}</h1>
                        @if($invoice->user->businessProfile->address)
                            <p class="text-zinc-400 text-sm mt-1">{{ $invoice->user->businessProfile->address }}</p>
                            <p class="text-zinc-400 text-sm">{{ $invoice->user->businessProfile->city }}, {{ $invoice->user->businessProfile->state }} {{ $invoice->user->businessProfile->zip }}</p>
                        @endif
                    @else
                        <h1 class="text-xl font-semibold">{{ $invoice->user->name }}</h1>
                    @endif
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold">INVOICE</p>
                    <p class="text-zinc-400 text-sm font-mono mt-1">{{ $invoice->invoice_number }}</p>
                </div>
            </div>

            <div class="px-8 py-6">
                <div class="grid md:grid-cols-2 gap-8 mb-8">
                    <div>
                        <p class="text-xs text-zinc-400 uppercase tracking-wider font-medium mb-2">Bill To</p>
                        <p class="font-semibold text-zinc-900">{{ $invoice->client->name }}</p>
                        @if($invoice->client->company)
                            <p class="text-zinc-600 text-sm">{{ $invoice->client->company }}</p>
                        @endif
                        @if($invoice->client->address)
                            <p class="text-zinc-500 text-sm mt-1">{{ $invoice->client->address }}</p>
                            <p class="text-zinc-500 text-sm">{{ $invoice->client->city }}, {{ $invoice->client->state }} {{ $invoice->client->zip }}</p>
                        @endif
                    </div>
                    <div class="md:text-right space-y-1">
                        <div>
                            <span class="text-xs text-zinc-400 uppercase tracking-wider">Issue Date</span>
                            <p class="text-zinc-700 font-medium">{{ $invoice->issue_date->format('F d, Y') }}</p>
                        </div>
                        <div>
                            <span class="text-xs text-zinc-400 uppercase tracking-wider">Due Date</span>
                            <p class="font-medium {{ $invoice->is_overdue ? 'text-red-600' : 'text-zinc-700' }}">{{ $invoice->due_date->format('F d, Y') }}</p>
                        </div>
                        @if($invoice->status === 'paid')
                            <div class="pt-2">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 text-sm font-medium rounded-full border border-emerald-200">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
                                    Paid
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Items --}}
                <table class="w-full text-sm mb-6">
                    <thead>
                        <tr class="border-b-2 border-zinc-200">
                            <th class="text-left py-3 font-semibold text-zinc-700">Description</th>
                            <th class="text-right py-3 font-semibold text-zinc-700 w-20">Qty</th>
                            <th class="text-right py-3 font-semibold text-zinc-700 w-28">Rate</th>
                            <th class="text-right py-3 font-semibold text-zinc-700 w-28">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @foreach($invoice->items as $item)
                            <tr>
                                <td class="py-3 text-zinc-700">{{ $item->description }}</td>
                                <td class="py-3 text-right text-zinc-500">{{ $item->quantity == intval($item->quantity) ? intval($item->quantity) : $item->quantity }}</td>
                                <td class="py-3 text-right text-zinc-500">${{ number_format($item->unit_price, 2) }}</td>
                                <td class="py-3 text-right text-zinc-800 font-medium">${{ number_format($item->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="flex justify-end">
                    <div class="w-72 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-zinc-500">Subtotal</span>
                            <span class="text-zinc-700">${{ number_format($invoice->subtotal, 2) }}</span>
                        </div>
                        @if($invoice->tax_rate > 0)
                            <div class="flex justify-between text-sm">
                                <span class="text-zinc-500">Tax ({{ $invoice->tax_rate }}%)</span>
                                <span class="text-zinc-700">${{ number_format($invoice->tax_amount, 2) }}</span>
                            </div>
                        @endif
                        @if($invoice->discount_amount > 0)
                            <div class="flex justify-between text-sm">
                                <span class="text-zinc-500">Discount</span>
                                <span class="text-emerald-600">-${{ number_format($invoice->discount_amount, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between pt-3 border-t-2 border-zinc-200">
                            <span class="font-bold text-zinc-900 text-lg">Total</span>
                            <span class="font-bold text-zinc-900 text-lg">${{ number_format($invoice->total, 2) }}</span>
                        </div>
                        @if($invoice->amount_paid > 0 && $invoice->status !== 'paid')
                            <div class="flex justify-between text-sm">
                                <span class="text-zinc-500">Paid</span>
                                <span class="text-emerald-600">-${{ number_format($invoice->amount_paid, 2) }}</span>
                            </div>
                            <div class="flex justify-between font-bold text-amber-600">
                                <span>Balance Due</span>
                                <span>${{ number_format($invoice->balance_due, 2) }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                @if($invoice->notes)
                    <div class="mt-8 pt-6 border-t border-zinc-100">
                        <p class="text-xs text-zinc-400 uppercase tracking-wider font-medium mb-1">Notes</p>
                        <p class="text-sm text-zinc-600">{{ $invoice->notes }}</p>
                    </div>
                @endif
                @if($invoice->terms)
                    <div class="mt-3">
                        <p class="text-xs text-zinc-400 uppercase tracking-wider font-medium mb-1">Terms</p>
                        <p class="text-sm text-zinc-500">{{ $invoice->terms }}</p>
                    </div>
                @endif
            </div>
        </div>

        <p class="text-center text-zinc-400 text-xs mt-6">Powered by Invoicely</p>
    </div>
</body>
</html>
