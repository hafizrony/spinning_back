<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SpinEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'title',
        'phone',
        'status',
        'won_at',
    ];

    protected $casts = [
        'won_at' => 'datetime',
    ];

    /* =====================
     |  Relationships
     ===================== */

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function winner()
    {
        return $this->hasOne(Winner::class);
    }

    /* =====================
     |  Scopes
     ===================== */

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /* =====================
     |  Helpers
     ===================== */

    public function markAsWon(): void
    {
        $this->update([
            'status' => 'won',
            'won_at' => now(),
        ]);
    }
}
