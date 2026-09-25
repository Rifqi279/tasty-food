<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function berita()
    {
        $beritas = Berita::latest()->paginate(10);

        return view('admin.berita.index', compact('beritas'));
    }

    public function createBerita()
    {
        return view('admin.berita.create');
    }

    public function storeBerita(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'gambar' => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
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

        if ($request->has('is_utama')) {
            Berita::where('is_utama', true)->update([
                'is_utama' => false,
            ]);
        }

        Berita::create([
            'judul' => $request->judul,
            'slug' => $slug,
            'isi' => $request->isi,
            'gambar' => $namaGambar,
            'is_utama' => $request->has('is_utama'),
        ]);

        return redirect()
            ->route('admin.berita')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function editBerita(Berita $berita)
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function updateBerita(Request $request, Berita $berita)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'gambar' => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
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
            ){
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        if ($request->has('is_utama')) {

            Berita::where('id', '!=', $berita->id)
                ->where('is_utama', true)
                ->update([
                    'is_utama' => false,
                ]);
        }

        $berita->update([
            'judul' => $request->judul,
            'slug' => $slug,
            'isi' => $request->isi,
            'gambar' => $namaGambar,
            'is_utama' => $request->has('is_utama'),
        ]);

        return redirect()
            ->route('admin.berita')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroyBerita(Berita $berita)
    {
        if ($berita->gambar && File::exists(public_path('assets/images/' . $berita->gambar))) {
            File::delete(public_path('assets/images/' . $berita->gambar));
        }

        $berita->delete();

        return redirect()
            ->route('admin.berita')
            ->with('success', 'Berita berhasil dihapus.');
    }
}
