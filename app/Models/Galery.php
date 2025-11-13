<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galery extends Model
{
    use HasFactory;

    protected $table = 'galery';

    protected $fillable = [
        'judul',
        'deskripsi',
        'kategori_id',
        'user_id',
        'likes_count',
    ];

    /**
     * Get the kategori that owns the galery.
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Get the user that owns the galery.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function fotos()
    {
        return $this->hasMany(Foto::class, 'galery_id');
    }

    // Relasi dan method terkait like telah dihapus
}
