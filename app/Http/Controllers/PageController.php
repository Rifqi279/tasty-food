<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function home()
    {
        $berita = Berita::where('is_utama', false)->take(4)->get();
        $galeri = Galeri::take(6)->get();

        return view('pages.home', compact('berita', 'galeri'));
    }

    public function berita()
    {
        $beritaUtama = Berita::where('is_utama', true)->first();
        $beritaLainnya = Berita::where('is_utama', false)->get();

        return view('pages.berita', compact('beritaUtama', 'beritaLainnya'));
    }

    public function galeri()
    {
        $galeri = Galeri::all();
        return view('pages.galeri', compact('galeri'));
    }

    public function tentang()
    {
        return view('pages.tentang');
    }

    public function kontak()
    {
        return view('pages.kontak');
    }
}
