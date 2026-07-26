<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Berita;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beritas = [
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET, CONSECTETUR ADIPISCING ELIT',
                'slug' => 'berita-1',
                'isi' => 'Isi berita 1',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => true,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-2',
                'isi' => 'Isi berita 2',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-3',
                'isi' => 'Isi berita 3',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-4',
                'isi' => 'Isi berita 4',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-5',
                'isi' => 'Isi berita 5',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-6',
                'isi' => 'Isi berita 6',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-7',
                'isi' => 'Isi berita 7',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-8',
                'isi' => 'Isi berita 8',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-9',
                'isi' => 'Isi berita 9',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-10',
                'isi' => 'Isi berita 10',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-11',
                'isi' => 'Isi berita 11',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-12',
                'isi' => 'Isi berita 12',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-13',
                'isi' => 'Isi berita 13',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-14',
                'isi' => 'Isi berita 14',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-15',
                'isi' => 'Isi berita 15',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-16',
                'isi' => 'Isi berita 16',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-17',
                'isi' => 'Isi berita 17',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'LOREM IPSUM DOLOR SIT AMET',
                'slug' => 'berita-18',
                'isi' => 'Isi berita 18',
                'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
                'is_utama' => false,
            ],
        ];

        foreach ($beritas as $berita) {
            Berita::create($berita);
        }
    }
}