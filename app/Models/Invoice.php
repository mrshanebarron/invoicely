<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Invoice extends Model
{
    protected $guarded = [];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'sent_at' => 'datetime',
        'viewed_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('sort_order');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getFormattedTotalAttribute(): string
    {
        return '$' . number_format($this->total, 2);
    }

    public function getBalanceDueAttribute(): float
    {
        return max(0, $this->total - $this->amount_paid);
    }

    public function getFormattedBalanceAttribute(): string
    {
        return '$' . number_format($this->balance_due, 2);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'bg-zinc-500/10 text-zinc-400 border border-zinc-500/20',
            'sent' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
            'viewed' => 'bg-purple-500/10 text-purple-400 border border-purple-500/20',
            'paid' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
            'overdue' => 'bg-red-500/10 text-red-400 border border-red-500/20',
            'cancelled' => 'bg-zinc-500/10 text-zinc-500 border border-zinc-500/20',
            default => 'bg-zinc-500/10 text-zinc-400 border border-zinc-500/20',
        };
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date->isPast() && !in_array($this->status, ['paid', 'cancelled']);
    }

    public static function generateNumber(): string
    {
        $year = date('Y');
        $last = static::where('invoice_number', 'like', "INV-{$year}-%")
            ->orderByDesc('id')
            ->value('invoice_number');

        if ($last) {
            $num = (int) substr($last, -4) + 1;
        } else {
            $num = 1;
        }

        return "INV-{$year}-" . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public static function generateShareToken(): string
    {
        return Str::random(48);
    }

    public function recalculate(): void
    {
        $subtotal = $this->items()->sum('amount');
        $taxAmount = round($subtotal * ($this->tax_rate / 100), 2);
        $total = $subtotal + $taxAmount - $this->discount_amount;

        $this->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total' => max(0, $total),
        ]);
    }
}
