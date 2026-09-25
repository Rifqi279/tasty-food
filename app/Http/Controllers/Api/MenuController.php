<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::latest()->get();

        return response()->json($menus);
    }

    public function show(Menu $menu)
    {
        return response()->json($menu);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|max:255',
            'deskripsi' => 'required',
            'gambar'    => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
        ]);

        $namaGambar = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaGambar = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/images'), $namaGambar);
        }

        $menu = Menu::create([
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi,
            'gambar'    => $namaGambar,
        ]);

        return response()->json($menu, 201);
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'nama'      => 'required|max:255',
            'deskripsi' => 'required',
            'gambar'    => 'nullable|file|mimes:jpg,jpeg,png,webp,avif|max:5120',
        ]);

        $namaGambar = $menu->gambar;

        if ($request->hasFile('gambar')) {
            if ($menu->gambar && File::exists(public_path('assets/images/' . $menu->gambar))) {
                File::delete(public_path('assets/images/' . $menu->gambar));
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/images'), $namaGambar);
        }

        $menu->update([
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi,
            'gambar'    => $namaGambar,
        ]);

        return response()->json($menu);
    }

    public function destroy(Menu $menu)
    {
        if ($menu->gambar && File::exists(public_path('assets/images/' . $menu->gambar))) {
            File::delete(public_path('assets/images/' . $menu->gambar));
        }

        $menu->delete();

        return response()->json([
            'message' => 'Menu berhasil dihapus.'
        ]);
    }
}