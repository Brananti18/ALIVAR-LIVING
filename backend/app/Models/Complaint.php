<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Complaint extends Model
{
    protected $fillable = [
        'tenant_id',
        'room_id',
        'title',
        'category',
        'description',
        'status',
        'admin_note',
        'forwarded_at',
        'photo_path',
        'owner_reply',
        'rejection_reason',
        'owner_replied_at',
        'tenant_confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'forwarded_at' => 'datetime',
            'owner_replied_at' => 'datetime',
            'tenant_confirmed_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function technicians(): BelongsToMany
    {
        return $this->belongsToMany(
            Technician::class,
            'complaint_technician'
        )->withPivot([
            'assigned_by',
            'status',
            'notes',
            'assigned_at',
        ])->withTimestamps();
    }
}
