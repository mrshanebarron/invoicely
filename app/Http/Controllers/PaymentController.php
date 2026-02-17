<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function store(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'method' => 'required|in:cash,check,bank_transfer,credit_card,paypal,other',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'payment_date' => 'required|date',
        ]);

        $invoice->payments()->create($validated);

        $totalPaid = $invoice->payments()->sum('amount');
        $invoice->update(['amount_paid' => $totalPaid]);

        if ($totalPaid >= $invoice->total) {
            $invoice->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        }

        // Update client totals
        $client = $invoice->client;
        $client->update([
            'total_billed' => $client->invoices()->sum('total'),
            'total_paid' => $client->invoices()->where('status', 'paid')->sum('total'),
        ]);

        return back()->with('success', 'Payment recorded.');
    }
}
