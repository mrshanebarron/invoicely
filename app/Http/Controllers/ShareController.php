<?php

namespace App\Http\Controllers;

use App\Models\Invoice;

class ShareController extends Controller
{
    public function show(string $token)
    {
        $invoice = Invoice::where('share_token', $token)
            ->with('client', 'items', 'user.businessProfile')
            ->firstOrFail();

        // Mark as viewed if sent
        if ($invoice->status === 'sent' && !$invoice->viewed_at) {
            $invoice->update([
                'status' => 'viewed',
                'viewed_at' => now(),
            ]);
        }

        return view('share.invoice', compact('invoice'));
    }
}
