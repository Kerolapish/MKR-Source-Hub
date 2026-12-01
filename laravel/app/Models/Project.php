<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    protected $table = 'projects';

    protected $fillable = [
        'project_title',
        'client_agency',
        'start_date',
        'end_date',
        'budget',
        'status',
    ];

    public function contractors(): BelongsToMany
    {
        return $this->belongsToMany(Contractor::class, 'contractor_projects')
            ->withPivot(['role_assigned', 'contract_value', 'remarks'])
            ->withTimestamps();
    }
}
