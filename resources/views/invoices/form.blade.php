@extends('layouts.app')
@section('title', isset($invoice) ? 'Edit Invoice' : 'New Invoice')
@section('header')
    <div class="flex items-center gap-2 text-sm">
        <a href="{{ route('invoices.index') }}" class="text-zinc-500 hover:text-zinc-300">Invoices</a>
        <svg class="w-4 h-4 text-zinc-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="font-semibold text-white">{{ isset($invoice) ? 'Edit ' . $invoice->invoice_number : 'New Invoice' }}</span>
    </div>
@endsection

@section('content')
    <form method="POST"
          action="{{ isset($invoice) ? route('invoices.update', $invoice) : route('invoices.store') }}"
          x-data="invoiceForm()"
          class="max-w-4xl">
        @csrf
        @if(isset($invoice)) @method('PUT') @endif

        @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-4 mb-6">
                <ul class="text-sm text-red-400 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                {{-- Invoice Info --}}
                <div class="bg-zinc-900/50 border border-white/5 rounded-xl">
                    <div class="px-6 py-4 border-b border-white/5">
                        <h2 class="font-semibold text-white">Invoice Details</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Client</label>
                                <select name="client_id" required class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-zinc-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Select client...</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" {{ old('client_id', $invoice->client_id ?? '') == $client->id ? 'selected' : '' }}>
                                            {{ $client->name }} {{ $client->company ? '(' . $client->company . ')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Invoice Number</label>
                                <input type="text" name="invoice_number" value="{{ old('invoice_number', $invoice->invoice_number ?? $nextNumber ?? '') }}" required
                                       class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500 font-mono"
                                       {{ isset($invoice) ? 'readonly' : '' }}>
                            </div>
                        </div>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Issue Date</label>
                                <input type="date" name="issue_date" value="{{ old('issue_date', isset($invoice) ? $invoice->issue_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required
                                       class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-zinc-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Due Date</label>
                                <input type="date" name="due_date" value="{{ old('due_date', isset($invoice) ? $invoice->due_date->format('Y-m-d') : now()->addDays(30)->format('Y-m-d')) }}" required
                                       class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-zinc-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Line Items --}}
                <div class="bg-zinc-900/50 border border-white/5 rounded-xl">
                    <div class="px-6 py-4 border-b border-white/5 flex items-center justify-between">
                        <h2 class="font-semibold text-white">Line Items</h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <div class="grid grid-cols-12 gap-2 text-xs text-zinc-500 uppercase tracking-wider px-1">
                                <div class="col-span-6">Description</div>
                                <div class="col-span-2 text-right">Qty</div>
                                <div class="col-span-2 text-right">Rate</div>
                                <div class="col-span-2 text-right">Amount</div>
                            </div>

                            <template x-for="(item, index) in items" :key="index">
                                <div class="grid grid-cols-12 gap-2 items-center">
                                    <div class="col-span-6">
                                        <input type="text" :name="'items[' + index + '][description]'" x-model="item.description" required placeholder="Service description"
                                               class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <div class="col-span-2">
                                        <input type="number" :name="'items[' + index + '][quantity]'" x-model.number="item.quantity" min="0.01" step="0.01" required
                                               class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm text-right focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <div class="col-span-2">
                                        <input type="number" :name="'items[' + index + '][unit_price]'" x-model.number="item.unit_price" min="0" step="0.01" required
                                               class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm text-right focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <div class="col-span-1 text-right text-sm text-zinc-300 font-medium" x-text="'$' + (item.quantity * item.unit_price).toFixed(2)"></div>
                                    <div class="col-span-1 text-right">
                                        <button type="button" @click="removeItem(index)" x-show="items.length > 1" class="text-zinc-600 hover:text-red-400 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <button type="button" @click="addItem()" class="mt-4 px-4 py-2 bg-white/5 border border-white/10 hover:bg-white/10 text-zinc-300 text-sm font-medium rounded-lg transition">
                            + Add Line Item
                        </button>
                    </div>
                </div>

                {{-- Notes --}}
                <div class="bg-zinc-900/50 border border-white/5 rounded-xl">
                    <div class="px-6 py-4 border-b border-white/5">
                        <h2 class="font-semibold text-white">Notes & Terms</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Notes</label>
                            <textarea name="notes" rows="2" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-zinc-300 text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Thank you for your business!">{{ old('notes', $invoice->notes ?? '') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Terms</label>
                            <textarea name="terms" rows="2" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-zinc-300 text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Net 30">{{ old('terms', $invoice->terms ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                <div class="bg-zinc-900/50 border border-white/5 rounded-xl p-6 space-y-4">
                    <div>
                        <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Tax Rate (%)</label>
                        <input type="number" name="tax_rate" step="0.01" min="0" max="100" x-model.number="taxRate"
                               value="{{ old('tax_rate', $invoice->tax_rate ?? 0) }}"
                               class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Discount ($)</label>
                        <input type="number" name="discount_amount" step="0.01" min="0" x-model.number="discount"
                               value="{{ old('discount_amount', $invoice->discount_amount ?? 0) }}"
                               class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div class="border-t border-white/5 pt-4 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Subtotal</span>
                            <span class="text-zinc-300" x-text="'$' + subtotal.toFixed(2)"></span>
                        </div>
                        <div class="flex justify-between" x-show="taxRate > 0">
                            <span class="text-zinc-500">Tax (<span x-text="taxRate"></span>%)</span>
                            <span class="text-zinc-300" x-text="'$' + taxAmount.toFixed(2)"></span>
                        </div>
                        <div class="flex justify-between" x-show="discount > 0">
                            <span class="text-zinc-500">Discount</span>
                            <span class="text-emerald-400" x-text="'-$' + discount.toFixed(2)"></span>
                        </div>
                        <div class="flex justify-between text-base font-semibold pt-2 border-t border-white/5">
                            <span class="text-white">Total</span>
                            <span class="text-white" x-text="'$' + total.toFixed(2)"></span>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 bg-indigo-500 hover:bg-indigo-400 text-white text-sm font-semibold rounded-lg transition mt-4">
                        {{ isset($invoice) ? 'Update Invoice' : 'Create Invoice' }}
                    </button>
                </div>
            </div>
        </div>
    </form>

    <script>
        function invoiceForm() {
            return {
                items: @json(isset($invoice) ? $invoice->items->map(fn($i) => ['description' => $i->description, 'quantity' => $i->quantity, 'unit_price' => $i->unit_price]) : [['description' => '', 'quantity' => 1, 'unit_price' => 0]]),
                taxRate: {{ old('tax_rate', $invoice->tax_rate ?? 0) }},
                discount: {{ old('discount_amount', $invoice->discount_amount ?? 0) }},
                get subtotal() {
                    return this.items.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0);
                },
                get taxAmount() {
                    return this.subtotal * (this.taxRate / 100);
                },
                get total() {
                    return Math.max(0, this.subtotal + this.taxAmount - this.discount);
                },
                addItem() {
                    this.items.push({ description: '', quantity: 1, unit_price: 0 });
                },
                removeItem(index) {
                    this.items.splice(index, 1);
                }
            }
        }
    </script>
@endsection
