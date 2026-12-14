<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantPaymentAccount extends Model
{
    public const STATUS_PENDING = 'Menunggu Verifikasi';

    public const STATUS_VERIFIED = 'Terverifikasi';

    public const STATUS_REJECTED = 'Ditolak';

    protected $fillable = [
        'tenant_id',
        'business_name',
        'account_owner_name',
        'bank_name',
        'account_number',
        'status',
        'provider_account_id',
        'submitted_at',
        'verified_at',
        'verification_note',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function isVerified(): bool
    {
        return $this->status === self::STATUS_VERIFIED;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function maskedAccountNumber(): string
    {
        $digits = (string) $this->account_number;
        $length = strlen($digits);

        if ($length <= 4) {
            return str_repeat('•', $length);
        }

        return str_repeat('•', max(4, $length - 4)).substr($digits, -4);
    }
}
