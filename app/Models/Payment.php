<?php

namespace App\Models;

use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'amount',
        'payment_method',
        'status',
        'paid_at',
        'transaction_reference',
        'midtrans_order_id',
        'snap_token',
        'snap_redirect_url',
        'payment_type',
        'qris_qr_string',
        'qris_image_url',
        'fraud_status',
        'expires_at',
        'raw_response',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            $builder->whereHas('order', function (Builder $query) {
                $context = app(TenantContext::class);

                if (! $context->hasTenant()) {
                    $query->whereRaw('1 = 0');

                    return;
                }

                $query->where('tenant_id', $context->tenantId());
            });
        });
    }

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
            'raw_response' => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
