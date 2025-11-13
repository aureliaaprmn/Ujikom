<?php

namespace App\Http\Controllers;

use App\Models\Galery;
use App\Models\Kategori;
use Illuminate\Http\Request;

class GaleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Galery::with('fotos', 'kategori', 'user');

        if ($request->has('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $galeries = $query->latest()->paginate(12);
        $kategoris = Kategori::all();

        return view('galeries.index', compact('galeries', 'kategoris'));
    }

    public function show(Galery $galery)
    {
        $galery->load('fotos', 'kategori', 'user');
        return view('galeries.show', compact('galery'));
    }
}
