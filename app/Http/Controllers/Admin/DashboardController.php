<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Galery;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Total counts
        $totalPosts = Post::count();
        $totalGalleries = Galery::count();
        $totalCategories = Kategori::count();
        $totalUsers = User::where('role', '!=', 'admin')->count();

        // Recent data
        $recentPosts = Post::with('kategori', 'user')
            ->latest()
            ->take(5)
            ->get();

        $recentGalleries = Galery::latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalPosts',
            'totalGalleries',
            'totalCategories',
            'totalUsers',
            'recentPosts',
            'recentGalleries'
        ));
    }
}
