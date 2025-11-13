<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Galery;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $latestPosts = Post::where('status', 'published')
            ->with('kategori', 'petugas')
            ->latest()
            ->take(6)
            ->get();

        $latestGaleries = Galery::with('fotos', 'kategori')
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact('latestPosts', 'latestGaleries'));
    }
}
