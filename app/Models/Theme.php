<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Theme extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'theme_json',
    ];

    protected $casts = [
        'theme_json' => 'array',
    ];

    /* =====================
     |  Relationships
     ===================== */

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
