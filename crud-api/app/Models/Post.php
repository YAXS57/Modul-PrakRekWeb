<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    // Izinkan user_id untuk diisi
    protected $fillable = ['title', 'content', 'user_id'];

    // Relasi: Post dimiliki oleh User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}