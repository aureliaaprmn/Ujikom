<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    
    protected $fillable = ['judul'];

    /**
     * Get the posts for the kategori.
     */
    public function posts()
    {
        return $this->hasMany(Post::class, 'kategori_id');
    }

    /**
     * Get the galleries for the kategori.
     */
    public function galeries()
    {
        return $this->hasMany(Galery::class, 'kategori_id');
    }
}
