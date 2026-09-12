<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = [
        'pending' => 'Pendente',
        'processing' => 'Em processamento',
        'complete' => 'Concluído',
        'canceled' => 'Cancelado',
        'closed' => 'Fechado',
        'holded' => 'Em espera',
        'paid' => 'Em processamento',
    ];

    protected $fillable = [
        'user_id',
        'number',
        'status',
        'hold_before_status',
        'customer_name',
        'email',
        'phone',
        'tax_id',
        'address',
        'number_address',
        'complement',
        'neighborhood',
        'city',
        'state',
        'zip',
        'payment_method',
        'subtotal',
        'discount',
        'total',
        'tracking_code',
        'paid_at',
        'paid_amount',
        'payment_installments',
        'infinitepay_slug',
        'infinitepay_checkout_url',
        'infinitepay_transaction_nsu',
        'infinitepay_receipt_url',
        'infinitepay_capture_method',
        'pagbank_order_id',
        'pagbank_charge_id',
        'pagbank_qr_text',
        'pagbank_qr_image_url',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'float',
            'discount' => 'float',
            'total' => 'float',
            'paid_at' => 'datetime',
            'paid_amount' => 'float',
            'payment_installments' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    public function creditMemos(): HasMany
    {
        return $this->hasMany(CreditMemo::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(OrderComment::class)->latest();
    }

    public function normalizedStatus(): string
    {
        return $this->status === 'paid' ? 'processing' : $this->status;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function isPaid(): bool
    {
        return $this->paid_at !== null;
    }

    public function paymentLabel(): string
    {
        if ($this->infinitepay_capture_method === 'pix' || $this->payment_method === 'pix') {
            return 'Pix';
        }

        return 'Cartão';
    }

    public function shippingAddress(): string
    {
        $parts = array_filter([
            trim($this->address.' '.$this->number_address),
            $this->complement,
            $this->neighborhood,
            trim($this->city.'/'.$this->state),
            $this->zip,
        ]);

        return implode(', ', $parts);
    }

    public function addComment(?string $comment, bool $notify = false): OrderComment
    {
        return $this->comments()->create([
            'status' => $this->statusLabel(),
            'comment' => $comment,
            'is_customer_notified' => $notify,
        ]);
    }

    public function canInvoice(): bool
    {
        return $this->invoices()->doesntExist()
            && in_array($this->normalizedStatus(), ['pending', 'processing'], true);
    }

    public function canShip(): bool
    {
        return $this->shipments()->doesntExist()
            && in_array($this->normalizedStatus(), ['pending', 'processing'], true);
    }

    public function canCancel(): bool
    {
        return in_array($this->normalizedStatus(), ['pending', 'processing', 'holded'], true);
    }

    public function canHold(): bool
    {
        return in_array($this->normalizedStatus(), ['pending', 'processing'], true);
    }

    public function canUnhold(): bool
    {
        return $this->normalizedStatus() === 'holded';
    }

    public function canCreditMemo(): bool
    {
        return $this->invoices()->exists()
            && $this->creditMemos()->doesntExist()
            && ! in_array($this->normalizedStatus(), ['canceled', 'closed'], true);
    }
}
