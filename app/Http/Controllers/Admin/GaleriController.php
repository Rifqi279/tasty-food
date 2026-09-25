<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class GaleriController extends Controller
{
    public function galeri()
    {
        $galeris = Galeri::latest()->paginate(10);

        return view('admin.galeri.index', compact('galeris'));
    }

    public function createGaleri()
    {
        return view('admin.galeri.create');
    }

    public function storeGaleri(Request $request)
    {
        $request->validate([
            'judul' => 'nullable|max:255',
            'deskripsi' => 'nullable',
            'gambar' => 'required|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
        ]);

        $namaGambar = null;

        if ($request->hasFile('gambar')) {

            $file = $request->file('gambar');

            $namaGambar = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('assets/images'), $namaGambar);
        }

        Galeri::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'gambar' => $namaGambar,
        ]);

        return redirect()
            ->route('admin.galeri')
            ->with('success', 'Galeri berhasil ditambahkan.');
    }

    public function editGaleri(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function updateGaleri(Request $request, Galeri $galeri)
    {
        $request->validate([
            'judul' => 'nullable|max:255',
            'deskripsi' => 'nullable',
            'gambar' => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
        ]);

        $namaGambar = $galeri->gambar;

        if ($request->hasFile('gambar')) {

            if ($galeri->gambar && File::exists(public_path('assets/images/' . $galeri->gambar))) {
                File::delete(public_path('assets/images/' . $galeri->gambar));
            }

            $file = $request->file('gambar');

            $namaGambar = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('assets/images'), $namaGambar);
        }

        $galeri->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'gambar' => $namaGambar,
        ]);

        return redirect()
            ->route('admin.galeri')
            ->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroyGaleri(Galeri $galeri)
    {
        if ($galeri->gambar && File::exists(public_path('assets/images/' . $galeri->gambar))) {
            File::delete(public_path('assets/images/' . $galeri->gambar));
        }

        $galeri->delete();

        return redirect()
            ->route('admin.galeri')
            ->with('success', 'Galeri berhasil dihapus.');
    }
}
