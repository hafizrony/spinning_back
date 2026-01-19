<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Winner extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'spin_entry_id',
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

    public function spinEntry()
    {
        return $this->belongsTo(SpinEntry::class);
    }
}
