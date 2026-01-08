<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi lewat mass assignment
    protected $fillable = [
        'user_id',
        'filename',
    ];

    /**
     * Hubungan Photo → User
     * Setiap foto dimiliki oleh satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}