<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Foto;
use App\Models\Galery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FotoController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_foto' => 'required|string|max:255',
            'galery_id' => 'required|exists:galery,id',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('fotos', 'public');
            $validated['path'] = $path;
        }

        Foto::create($validated);

        return redirect()->route('admin.galeries.show', $validated['galery_id'])
            ->with('success', 'Foto berhasil ditambahkan!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Foto $foto)
    {
        if ($foto->path && Storage::disk('public')->exists($foto->path)) {
            Storage::disk('public')->delete($foto->path);
        }

        $galeryId = $foto->galery_id;
        $foto->delete();

        return redirect()->route('admin.galeries.show', $galeryId)
            ->with('success', 'Foto berhasil dihapus!');
    }
}
