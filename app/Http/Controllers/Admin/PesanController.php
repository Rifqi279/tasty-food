<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesan;

class PesanController extends Controller
{
    public function pesan()
    {
        $pesans = Pesan::latest()->paginate(10);

        return view('admin.pesan.index', compact('pesans'));
    }

    public function showPesan(Pesan $pesan)
    {
        $pesan->update(['is_read' => true]);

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
