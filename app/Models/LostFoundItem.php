<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LostFoundItem extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'type',
        'category',
        'location',
        'incident_date',
        'public_description',
        'status',
    ];

    protected $casts = [
        'incident_date' => 'date',
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function claims(): HasMany
    {
        return $this->hasMany(ItemClaim::class);
    }
}