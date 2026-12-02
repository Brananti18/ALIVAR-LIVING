<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'photo_path',
        'owner_reply',
        'rejection_reason',
        'owner_replied_at',
        'tenant_confirmed_at',
        'forwarded_at',
    ];

    protected function casts(): array
    {
        return [
            'owner_replied_at' => 'datetime',
            'tenant_confirmed_at' => 'datetime',
            'forwarded_at' => 'datetime',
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
}
