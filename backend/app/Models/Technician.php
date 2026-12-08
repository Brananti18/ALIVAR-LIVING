<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Technician extends Model
{
    protected $fillable = [
        'owner_id',
        'name',
        'phone',
        'specialization',
        'address',
        'description',
        'availability',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function complaints(): BelongsToMany
    {
        return $this->belongsToMany(
            Complaint::class,
            'complaint_technician'
        )->withPivot([
            'assigned_by',
            'status',
            'notes',
            'assigned_at',
        ])->withTimestamps();
    }
}
