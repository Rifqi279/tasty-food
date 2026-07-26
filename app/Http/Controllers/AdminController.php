<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Menu;
use App\Models\Pesan;
use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBerita = Berita::count();
        $totalGaleri = Galeri::count();
        $totalMenu = Menu::count();

        return view('admin.dashboard', compact(
            'totalBerita',
            'totalGaleri',
            'totalMenu'
        ));
    }

    public function profil()
    {
        $profil = ProfilPerusahaan::first();

        return view('admin.profil', compact('profil'));
    }


    public function updateProfil(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'required|string',
            'tentang_singkat' => 'required|string',
            'tentang_lengkap' => 'required|string',
            'visi' => 'required|string',
            'misi' => 'required|string',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'google_maps_url' => 'required|url',
            'footer_description' => 'required|string',
            'facebook_url' => 'required|url|max:255',
            'twitter_url' => 'required|url|max:255',
            'hero_image' => 'nullable|file|mimes:jpeg,jpg,png,gif,svg,webp,avif|max:5120',
            'banner_image' => 'nullable|file|mimes:jpeg,jpg,png,gif,svg,webp,avif|max:5120',
        ]);

        $profil = ProfilPerusahaan::first();

        $heroImage = $profil->hero_image;
        $bannerImage = $profil->banner_image;

        // Upload hero image
        $heroFile = $request->file('hero_image');
        if ($heroFile && $heroFile->isValid()) {
            // Delete old file if exists
            if ($profil->hero_image && File::exists(public_path('assets/images/' . $profil->hero_image))) {
                File::delete(public_path('assets/images/' . $profil->hero_image));
            }

            // Ensure directory exists
            $imageDir = public_path('assets/images');
            if (!File::isDirectory($imageDir)) {
                File::makeDirectory($imageDir, 0755, true, true);
            }

            // Save file with unique timestamp
            $uniqueId = time() . '_' . uniqid();
            $heroImage = $uniqueId . '_hero.' . $heroFile->getClientOriginalExtension();
            $heroFile->move($imageDir, $heroImage);

        }

        // Upload banner image
        $bannerFile = $request->file('banner_image');
        if ($bannerFile && $bannerFile->isValid()) {
            // Delete old file if exists
            if ($profil->banner_image && File::exists(public_path('assets/images/' . $profil->banner_image))) {
                File::delete(public_path('assets/images/' . $profil->banner_image));
            }

            // Ensure directory exists
            $imageDir = public_path('assets/images');
            if (!File::isDirectory($imageDir)) {
                File::makeDirectory($imageDir, 0755, true, true);
            }

            // Save file with unique timestamp
            $uniqueId = time() . '_' . uniqid();
            $bannerImage = $uniqueId . '_banner.' . $bannerFile->getClientOriginalExtension();
            $bannerFile->move($imageDir, $bannerImage);

        }

        // Update profil data
        $profil->update([
            'nama_perusahaan' => $request->nama_perusahaan,
            'hero_title' => $request->hero_title,
            'hero_subtitle' => $request->hero_subtitle,
            'tentang_singkat' => $request->tentang_singkat,
            'tentang_lengkap' => $request->tentang_lengkap,
            'visi' => $request->visi,
            'misi' => $request->misi,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'email' => $request->email,
            'google_maps_url' => $request->google_maps_url,
            'footer_description' => $request->footer_description,
            'facebook_url' => $request->facebook_url,
            'twitter_url' => $request->twitter_url,
            'hero_image' => $heroImage,
            'banner_image' => $bannerImage,
        ]);

        return redirect()
            ->route('admin.profil')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function berita()
    {
        $beritas = Berita::latest()->get();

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

    public function galeri()
    {
        $galeris = Galeri::latest()->get();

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

    public function menu()
    {
        $menus = Menu::latest()->get();

        return view('admin.menu.index', compact('menus'));
    }

    public function createMenu()
    {
        return view('admin.menu.create');
    }

    public function storeMenu(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'deskripsi' => 'required',
            'gambar' => 'required|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
        ]);

        $namaGambar = null;

        if ($request->hasFile('gambar')) {

            $file = $request->file('gambar');

            $namaGambar = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('assets/images'), $namaGambar);
        }

        Menu::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'gambar' => $namaGambar,
        ]);

        return redirect()
            ->route('admin.menu')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function editMenu(Menu $menu)
    {
        return view('admin.menu.edit', compact('menu'));
    }

    public function updateMenu(Request $request, Menu $menu)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'deskripsi' => 'required',
            'gambar' => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
        ]);

        $namaGambar = $menu->gambar;

        if ($request->hasFile('gambar')) {

            if (
                $menu->gambar &&
                File::exists(public_path('assets/images/' . $menu->gambar))
            ) {
                File::delete(public_path('assets/images/' . $menu->gambar));
            }

            $file = $request->file('gambar');

            $namaGambar = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('assets/images'), $namaGambar);
        }

        $menu->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'gambar' => $namaGambar,
        ]);

        return redirect()
            ->route('admin.menu')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroyMenu(Menu $menu)
    {
        if ($menu->gambar && File::exists(public_path('assets/images/' . $menu->gambar))) {
            File::delete(public_path('assets/images/' . $menu->gambar));
        }

        $menu->delete();

        return redirect()
            ->route('admin.menu')
            ->with('success', 'Menu berhasil dihapus.');
    }

    public function pesan()
    {
        $pesans = Pesan::latest()->get();

        return view('admin.pesan.index', compact('pesans'));
    }

    public function showPesan(Pesan $pesan)
    {
        return view('admin.pesan.show', compact('pesan'));
    }

    public function destroyPesan(Pesan $pesan)
    {
        $pesan->delete();

        return redirect()
            ->route('admin.pesan')
            ->with('success', 'Pesan berhasil dihapus.');
    }
}