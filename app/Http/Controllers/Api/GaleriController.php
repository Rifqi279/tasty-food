<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->get();

        return response()->json($galeris);
    }

    public function show(Galeri $galeri)
    {
        return response()->json($galeri);
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar'    => 'required|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
            'judul'     => 'nullable|max:255',
            'deskripsi' => 'nullable',
        ]);

        $namaGambar = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaGambar = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/images'), $namaGambar);
        }

        $galeri = Galeri::create([
            'gambar'    => $namaGambar,
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        return response()->json($galeri, 201);
    }

    public function update(Request $request, Galeri $galeri)
    {
        $request->validate([
            'gambar'    => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
            'judul'     => 'nullable|max:255',
            'deskripsi' => 'nullable',
        ]);

        $namaGambar = $galeri->gambar;

        if ($request->hasFile('gambar')) {
            if (
                $galeri->gambar &&
                File::exists(public_path('assets/images/' . $galeri->gambar))
            ) {
                File::delete(public_path('assets/images/' . $galeri->gambar));
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/images'), $namaGambar);
        }

        $galeri->update([
            'gambar'    => $namaGambar,
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        return response()->json($galeri);
    }

    public function destroy(Galeri $galeri)
    {
        if (
            $galeri->gambar &&
            File::exists(public_path('assets/images/' . $galeri->gambar))
        ) {
            File::delete(public_path('assets/images/' . $galeri->gambar));
        }

        $galeri->delete();

        return response()->json([
            'message' => 'Galeri berhasil dihapus.'
        ]);
    }
}