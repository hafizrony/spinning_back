<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'client_username',
        'client_phone',
        'spin_limit_perday',
        'is_active',
    ];

    protected $casts = [
        'spin_limit_perday' => 'integer',
        'is_active' => 'boolean',
    ];

    /* =====================
     |  Relationships
     ===================== */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function spinEntries()
    {
        return $this->hasMany(SpinEntry::class);
    }

    public function activeSpinEntries()
    {
        return $this->spinEntries()->where('status', 'active');
    }

    public function winners()
    {
        return $this->hasMany(Winner::class);
    }

    /* =====================
     |  Helpers
     ===================== */

    public function winnersTodayCount(): int
    {
        return $this->winners()
            ->where('won_at', '>=', now()->startOfDay())
            ->where('won_at', '<', now()->addDay()->startOfDay())
            ->count();
    }

    public function canSpinToday(): bool
    {
        return $this->winnersTodayCount() < $this->spin_limit_perday;
    }
}
