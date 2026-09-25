<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProfilPerusahaanController extends Controller
{
    public function index()
    {
        $profil = ProfilPerusahaan::first();

        return response()->json($profil);
    }

    public function update(Request $request)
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
            if ($profil->hero_image && File::exists(public_path('assets/images/' . $profil->hero_image))) {
                File::delete(public_path('assets/images/' . $profil->hero_image));
            }

            $imageDir = public_path('assets/images');

            if (!File::isDirectory($imageDir)) {
                File::makeDirectory($imageDir, 0755, true, true);
            }

            $uniqueId = time() . '_' . uniqid();
            $heroImage = $uniqueId . '_hero.' . $heroFile->getClientOriginalExtension();

            $heroFile->move($imageDir, $heroImage);
        }

        // Upload banner image
        $bannerFile = $request->file('banner_image');

        if ($bannerFile && $bannerFile->isValid()) {
            if ($profil->banner_image && File::exists(public_path('assets/images/' . $profil->banner_image))) {
                File::delete(public_path('assets/images/' . $profil->banner_image));
            }

            $imageDir = public_path('assets/images');

            if (!File::isDirectory($imageDir)) {
                File::makeDirectory($imageDir, 0755, true, true);
            }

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

        return response()->json([
            'message' => 'Profil perusahaan berhasil diperbarui.',
            'data' => $profil
        ]);
    }
}