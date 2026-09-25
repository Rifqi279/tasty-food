<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MenuController extends Controller
{
    public function menu()
    {
        $menus = Menu::latest()->paginate(10);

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
}
