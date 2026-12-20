<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'project_code',
        'name',
        'description',
        'location',
        'customer_id',
        'manager_id',
        'planned_start_date',
        'planned_end_date',
        'status',
        'estimated_budget',
    ];

    protected function casts(): array
    {
        return [
            'planned_start_date' => 'date',
            'planned_end_date' => 'date',
            'estimated_budget' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(Manager::class);
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
    
    public function tasks(): HasMany
{
    return $this->hasMany(Task::class);
}
}