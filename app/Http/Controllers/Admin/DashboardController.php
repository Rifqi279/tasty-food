<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Menu;

class DashboardController extends Controller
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
}
