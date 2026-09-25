<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::latest()->get();

        return response()->json($beritas);
    }

    public function show(Berita $berita)
    {
        return response()->json($berita);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'    => 'required|max:255',
            'isi'      => 'required',
            'gambar'   => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
            'is_utama' => 'nullable|boolean',
        ]);

        $namaGambar = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaGambar = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/images'), $namaGambar);
        }

        $slug = Str::slug($request->judul);
        $originalSlug = $slug;
        $counter = 1;

        while (Berita::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $isUtama = $request->boolean('is_utama');
        if ($isUtama) {
            Berita::where('is_utama', true)->update(['is_utama' => false]);
        }

        $berita = Berita::create([
            'judul'    => $request->judul,
            'slug'     => $slug,
            'isi'      => $request->isi,
            'gambar'   => $namaGambar,
            'is_utama' => $isUtama,
        ]);

        return response()->json($berita, 201);
    }

    public function update(Request $request, Berita $berita)
    {
        $request->validate([
            'judul'    => 'required|max:255',
            'isi'      => 'required',
            'gambar'   => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
            'is_utama' => 'nullable|boolean',
        ]);

        $namaGambar = $berita->gambar;
        if ($request->hasFile('gambar')) {
            if ($berita->gambar && File::exists(public_path('assets/images/' . $berita->gambar))) {
                File::delete(public_path('assets/images/' . $berita->gambar));
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/images'), $namaGambar);
        }

        $slug = $berita->slug;
        if ($request->judul != $berita->judul) {
            $slug = Str::slug($request->judul);
            $originalSlug = $slug;
            $counter = 1;

            while (
                Berita::where('slug', $slug)
                    ->where('id', '!=', $berita->id)
                    ->exists()
            ) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        $isUtama = $request->boolean('is_utama');
        if ($isUtama) {
            Berita::where('id', '!=', $berita->id)
                ->where('is_utama', true)
                ->update(['is_utama' => false]);
        }

        $berita->update([
            'judul'    => $request->judul,
            'slug'     => $slug,
            'isi'      => $request->isi,
            'gambar'   => $namaGambar,
            'is_utama' => $isUtama,
        ]);

        return response()->json($berita);
    }

    public function destroy(Berita $berita)
    {

        if ($berita->gambar && File::exists(public_path('assets/images/' . $berita->gambar))) {
            File::delete(public_path('assets/images/' . $berita->gambar));
        }

        $berita->delete();

        return response()->json([
            'message' => 'Berita berhasil dihapus.'
        ]);
    }
}