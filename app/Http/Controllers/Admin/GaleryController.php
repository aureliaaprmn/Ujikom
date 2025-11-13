<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galery;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GaleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galeries = Galery::with('kategori', 'user', 'fotos')->latest()->paginate(10);
        return view('admin.galeries.index', compact('galeries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.galeries.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori_id' => 'required|exists:kategori,id',
        ]);

        $validated['user_id'] = Auth::id();

        Galery::create($validated);

        return redirect()->route('admin.galeries.index')
            ->with('success', 'Galeri berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Galery $galery)
    {
        $galery->load('fotos', 'kategori', 'user');
        return view('admin.galeries.show', compact('galery'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Galery $galery)
    {
        $kategoris = Kategori::all();
        return view('admin.galeries.edit', compact('galery', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Galery $galery)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori_id' => 'required|exists:kategori,id',
        ]);

        $galery->update($validated);

        return redirect()->route('admin.galeries.index')
            ->with('success', 'Galeri berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Galery $galery)
    {
        $galery->delete();

        return redirect()->route('admin.galeries.index')
            ->with('success', 'Galeri berhasil dihapus!');
    }
}
