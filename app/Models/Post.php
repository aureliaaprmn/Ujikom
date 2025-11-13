<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'judul',
        'kategori_id',
        'isi',
        'petugas_id',
        'status'
    ];

    /**
     * Get the kategori that owns the post.
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Get the petugas (user) that owns the post.
     */
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    /**
     * Get the galery associated with the post.
     */
    public function galery()
    {
        return $this->hasOne(Galery::class);
    }
}
