<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreSetting extends Model
{
    protected $fillable = [
        'branch_id',
        'store_name',
        'address',
        'phone',
        'whatsapp',
        'npwp',
        'logo_path',
        'tax_enabled',
        'tax_rate',
        'max_discount_percent',
        'price_rounding',
        'invoice_format',
        'sequence_reset',
        'paper_size',
        'printer_margin_mm',
        'auto_print',
    ];

    protected function casts(): array
    {
        return [
            'tax_enabled' => 'boolean',
            'tax_rate' => 'decimal:2',
            'auto_print' => 'boolean',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
