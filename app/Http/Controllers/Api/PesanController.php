<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pesan;

class PesanController extends Controller
{
    public function index()
    {
        $pesans = Pesan::latest()->get();

        return response()->json($pesans);
    }

    public function show(Pesan $pesan)
    {
        return response()->json($pesan);
    }

    public function markAsRead(Pesan $pesan)
    {
        $pesan->update([
            'is_read'=> true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesan ditandai sebagai sudah dibaca.',
            'data' => $pesan,
        ]);
    }

    public function destroy(Pesan $pesan)
    {
        $pesan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dihapus.',
        ]);
    }
}