<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
          'First_name',
        'Last_name',
        'address',
        'birth_date',
        'phone',
        'specialization',
        'project_id',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function project(): BelongsTo
    {
    return $this->belongsTo(Project::class);
    }
    public function tasks(): HasMany
{
    return $this->hasMany(Task::class);
}
}