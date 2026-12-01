<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Contractor extends Model
{
    protected $table = 'contractors';

    protected $fillable = [
        'company_name',
        'registration_no',
        'contact_person',
        'email',
        'phone_number',
        'address',
        'performance_rating',
    ];

    protected function casts(): array
    {
        return [
            'performance_rating' => 'decimal:1',
        ];
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'contractor_projects')
            ->withPivot(['role_assigned', 'contract_value', 'remarks'])
            ->withTimestamps();
    }
}
