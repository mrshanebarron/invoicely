<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::where('user_id', Auth::id())->with('client');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->latest()->paginate(15);

        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $clients = Client::where('user_id', Auth::id())->orderBy('name')->get();
        $nextNumber = Invoice::generateNumber();

        return view('invoices.form', compact('clients', 'nextNumber'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'invoice_number' => 'required|string|unique:invoices,invoice_number',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'terms' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:500',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $client = Client::where('user_id', Auth::id())->findOrFail($validated['client_id']);

        $invoice = Invoice::create([
            'user_id' => Auth::id(),
            'client_id' => $client->id,
            'invoice_number' => $validated['invoice_number'],
            'issue_date' => $validated['issue_date'],
            'due_date' => $validated['due_date'],
            'tax_rate' => $validated['tax_rate'] ?? 0,
            'discount_amount' => $validated['discount_amount'] ?? 0,
            'notes' => $validated['notes'],
            'terms' => $validated['terms'],
            'share_token' => Invoice::generateShareToken(),
        ]);

        foreach ($validated['items'] as $i => $item) {
            $invoice->items()->create([
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'amount' => round($item['quantity'] * $item['unit_price'], 2),
                'sort_order' => $i,
            ]);
        }

        $invoice->recalculate();

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice created.');
    }

    public function show(Invoice $invoice)
    {
        abort_unless($invoice->user_id === Auth::id(), 403);
        $invoice->load('client', 'items', 'payments');

        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        abort_unless($invoice->user_id === Auth::id(), 403);
        abort_unless($invoice->status === 'draft', 403);

        $invoice->load('items');
        $clients = Client::where('user_id', Auth::id())->orderBy('name')->get();

        return view('invoices.form', compact('invoice', 'clients'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->user_id === Auth::id(), 403);
        abort_unless($invoice->status === 'draft', 403);

        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'terms' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:500',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $client = Client::where('user_id', Auth::id())->findOrFail($validated['client_id']);

        $invoice->update([
            'client_id' => $client->id,
            'issue_date' => $validated['issue_date'],
            'due_date' => $validated['due_date'],
            'tax_rate' => $validated['tax_rate'] ?? 0,
            'discount_amount' => $validated['discount_amount'] ?? 0,
            'notes' => $validated['notes'],
            'terms' => $validated['terms'],
        ]);

        $invoice->items()->delete();

        foreach ($validated['items'] as $i => $item) {
            $invoice->items()->create([
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'amount' => round($item['quantity'] * $item['unit_price'], 2),
                'sort_order' => $i,
            ]);
        }

        $invoice->recalculate();

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice updated.');
    }

    public function send(Invoice $invoice)
    {
        abort_unless($invoice->user_id === Auth::id(), 403);

        $invoice->update([
            'status' => 'sent',
            'sent_at' => now(),
            'share_token' => $invoice->share_token ?? Invoice::generateShareToken(),
        ]);

        return back()->with('success', 'Invoice marked as sent. Share the link with your client.');
    }

    public function markPaid(Invoice $invoice)
    {
        abort_unless($invoice->user_id === Auth::id(), 403);

        $invoice->update([
            'status' => 'paid',
            'paid_at' => now(),
            'amount_paid' => $invoice->total,
        ]);

        // Update client totals
        $client = $invoice->client;
        $client->update([
            'total_paid' => $client->invoices()->where('status', 'paid')->sum('total'),
        ]);

        return back()->with('success', 'Invoice marked as paid.');
    }

    public function destroy(Invoice $invoice)
    {
        abort_unless($invoice->user_id === Auth::id(), 403);
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'Invoice deleted.');
    }
}
