<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Bill extends Model
{
    protected $fillable = [
        'user_id',
        'tenant_id',
        'title',
        'amount',
        'due_date',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'due_date' => 'date',
        ];
    }

    public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

public function tenant(): BelongsTo
{
    return $this->belongsTo(Tenant::class);
}

public function payments(): HasMany
{
    return $this->hasMany(Payment::class);
}
}
