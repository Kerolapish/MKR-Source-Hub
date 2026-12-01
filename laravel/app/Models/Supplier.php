<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $table = 'suppliers';

    protected $fillable = [
        'supplier_name',
        'contact_person',
        'email',
        'phone_number',
        'location',
    ];

    public function hardwareItems(): HasMany
    {
        return $this->hasMany(HardwareItem::class);
    }
}
