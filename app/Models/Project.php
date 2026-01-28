<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    // Tambahkan bagian ini:
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'type',
        'status',
    ];

    // Tambahkan relasi ke User (Mahasiswa)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}