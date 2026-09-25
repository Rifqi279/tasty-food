<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\ProfilController;
use App\Models\ProfilPerusahaan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminProfileImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_avif_images_are_accepted_for_profile_uploads(): void
    {
        ProfilPerusahaan::create([
            'nama_perusahaan' => 'Tasty Food',
            'logo' => null,
            'hero_title' => 'Hero Title',
            'hero_subtitle' => 'Hero Subtitle',
            'hero_image' => '',
            'banner_image' => '',
            'tentang_singkat' => 'Tentang singkat',
            'tentang_lengkap' => 'Tentang lengkap',
            'visi' => 'Visi',
            'misi' => 'Misi',
            'alamat' => 'Alamat',
            'telepon' => '08123456789',
            'email' => 'info@example.com',
            'google_maps_url' => 'https://example.com',
            'footer_description' => 'Footer description',
            'facebook_url' => null,
            'twitter_url' => null,
            'instagram_url' => null,
            'youtube_url' => null,
        ]);

        $filePath = 'C:/temp/hero-test.png';
        $this->assertFileExists($filePath);

        $request = new Request([
            'nama_perusahaan' => 'Tasty Food',
            'hero_title' => 'Hero Title',
            'hero_subtitle' => 'Hero Subtitle',
            'tentang_singkat' => 'Tentang singkat',
            'tentang_lengkap' => 'Tentang lengkap',
            'visi' => 'Visi',
            'misi' => 'Misi',
            'alamat' => 'Alamat',
            'telepon' => '08123456789',
            'email' => 'info@example.com',
            'google_maps_url' => 'https://example.com',
        ], [], [], [], [
            'hero_image' => new UploadedFile($filePath, 'hero.avif', 'image/avif', null, true),
        ], []);
        $request->setMethod('PUT');

        $response = (new ProfilController())->updateProfil($request);

        $this->assertNotNull(ProfilPerusahaan::first()->hero_image);
        $this->assertSame(302, $response->getStatusCode());
    }
}
