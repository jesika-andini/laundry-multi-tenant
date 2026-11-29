<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'order_id',
        'customer_id',
        'tenant_id',
        'subject',
        'description',
        'response',
        'status',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function attachmentUrl(): ?string
    {
        if (! preg_match('/^\s*Lampiran:\s*([^\r\n]+)$/mi', (string) $this->description, $matches)) {
            return null;
        }

        $path = parse_url(trim($matches[1]), PHP_URL_PATH);

        if (! is_string($path) || ! str_starts_with($path, '/storage/complaints/evidence/')) {
            return null;
        }

        return $path;
    }

    public function attachmentIsImage(): bool
    {
        return in_array($this->attachmentExtension(), ['jpg', 'jpeg', 'png', 'webp'], true);
    }

    public function attachmentIsVideo(): bool
    {
        return in_array($this->attachmentExtension(), ['mp4', 'mov', 'webm'], true);
    }

    public function descriptionWithoutAttachment(): string
    {
        $description = preg_replace('/^\s*Lampiran:[^\r\n]*(?:\r?\n)?/mi', '', (string) $this->description);

        return trim(preg_replace("/\n{3,}/", "\n\n", $description ?? (string) $this->description));
    }

    protected function attachmentExtension(): ?string
    {
        $path = $this->attachmentUrl();

        return $path ? strtolower(pathinfo($path, PATHINFO_EXTENSION)) : null;
    }
}
