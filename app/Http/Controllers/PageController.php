<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProfilPerusahaan;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Menu;
use App\Models\Pesan;

class PageController extends Controller
{
    public function home()
    {
        $profil = ProfilPerusahaan::first();

        $cards = Menu::latest()->get();

        $beritaUtama = Berita::where('is_utama', true)->first();

        if (!$beritaUtama) {
            $beritaUtama = Berita::latest()->first();
        }

        $beritaKecil = Berita::where('id', '!=', $beritaUtama->id)
            ->latest()
            ->take(4)
            ->get();

        $galeri = Galeri::latest()
                        ->take(6)
                        ->get();

                        $words = explode(' ', trim($profil->hero_title));

        return view('pages.home', compact('profil', 'cards', 'beritaUtama', 'beritaKecil', 'galeri', 'words'));
    }

    public function berita()
    {
        $profil = ProfilPerusahaan::first();
        
        $beritaUtama = Berita::where('is_utama', true)->first();

        if (!$beritaUtama) {
            $beritaUtama = Berita::latest()->first();
        }

        $beritaLainnya = collect();

        if ($beritaUtama) {
            $beritaLainnya = Berita::where('id', '!=', $beritaUtama->id)
                ->latest()
                ->paginate(12);
        }

        return view('pages.berita', compact('profil', 'beritaUtama', 'beritaLainnya'));
    }

    public function detailBerita($slug)
    {
        $profil = ProfilPerusahaan::first();

        $berita = Berita::where('slug', $slug)->firstOrFail();

        return view('pages.detail-berita', compact('profil', 'berita'));
    }

    public function galeri()
    {
        $profil = ProfilPerusahaan::first();

        $galeri = Galeri::latest()->paginate(12);

        return view('pages.galeri', compact('profil', 'galeri'));
    }

    public function tentang()
    {
        $profil = ProfilPerusahaan::first();

        return view('pages.tentang', compact('profil'));
    }

    public function kontak()
    {
        $profil = ProfilPerusahaan::first();

        return view('pages.kontak', compact('profil'));
    }

        public function storeKontak(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'email' => 'required|email',
            'subjek' => 'nullable|max:255',
            'pesan' => 'required',
        ]);

        Pesan::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'subjek' => $request->subjek,
            'pesan' => $request->pesan,
        ]);

        return redirect()
            ->route('kontak')
            ->with('success', 'Pesan berhasil dikirim.');
    }
}
