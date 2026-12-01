<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HardwareItem extends Model
{
    protected $table = 'hardware_items';

    protected $fillable = [
        'supplier_id',
        'item_name',
        'category',
        'specifications',
        'unit_cost',
        'lead_time_days',
    ];

    protected function casts(): array
    {
        return [
            'unit_cost' => 'decimal:2',
            'lead_time_days' => 'integer',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }
}
