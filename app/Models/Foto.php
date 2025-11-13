<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    use HasFactory;

    protected $table = 'foto';

    protected $fillable = [
        'judul_foto',
        'path',
        'galery_id',
    ];

    /**
     * Get the galery that owns the foto.
     */
    public function galery()
    {
        return $this->belongsTo(Galery::class, 'galery_id');
    }
}
