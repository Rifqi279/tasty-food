<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProfilPerusahaan;

class ProfilPerusahaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
    {
        ProfilPerusahaan::create([
            'nama_perusahaan' => 'Tasty Food',

            'logo' => null,

            'hero_title' => 'HEALTHY TASTY FOOD',

            'hero_subtitle' => 'Nikmati berbagai pilihan makanan lezat dengan bahan berkualitas dan cita rasa terbaik untuk menemani setiap momen Anda.',

            'hero_image' => 'img-4-2000x2000.avif',

            'banner_image' => 'Group 70@2x.avif',

            'tentang_singkat' => 'Tasty Food merupakan perusahaan kuliner yang menghadirkan berbagai pilihan makanan berkualitas dengan konsep sehat, lezat, dan modern.',

            'tentang_lengkap' => 'Tasty Food hadir dengan komitmen untuk memberikan pengalaman kuliner terbaik melalui penyajian makanan yang berkualitas, bahan pilihan, serta pelayanan yang profesional. Kami percaya bahwa makanan yang baik tidak hanya memiliki rasa yang lezat, tetapi juga memberikan nilai positif bagi setiap pelanggan.',

            'visi' => 'Menjadi perusahaan kuliner terpercaya yang menghadirkan makanan berkualitas, cita rasa terbaik, serta pelayanan profesional sehingga mampu menjadi pilihan utama masyarakat Indonesia.',

            'misi' => "• Tasty Food berkomitmen untuk menghadirkan makanan dengan kualitas terbaik menggunakan bahan-bahan yang segar dan terpilih. Kami senantiasa memberikan pelayanan yang ramah, cepat, dan profesional kepada setiap pelanggan serta terus berinovasi dalam menciptakan menu yang menarik, lezat, dan sesuai dengan kebutuhan serta selera masyarakat.",

            'alamat' => 'Jl. Terusan Mars Utara III No.8D, Manjahlega, Kec. Bandung Kidul, Kota Bandung, Jawa Barat 40267',

            'telepon' => '081234567890',

            'email' => 'info@tastyfood.com',

            'google_maps_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3319.75099516803!2d107.66160750681085!3d-6.942990827110819!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e7c381e3c323%3A0x5f5160f6c9796e4b!2sCYBERLABS%20-%20Jasa%20Digital%20Marketing%20%7C%20Jasa%20Pembuatan%20Website%20%7C%20Jasa%20Pembuatan%20Aplikasi!5e0!3m2!1sid!2sid!4v1785269585336!5m2!1sid!2sid',

            'footer_description' => 'Tasty Food menghadirkan berbagai pilihan hidangan berkualitas dengan cita rasa terbaik, menggunakan bahan-bahan segar dan pelayanan yang profesional untuk memberikan pengalaman kuliner yang berkesan bagi setiap pelanggan.',

            'facebook_url' => 'https://www.facebook.com/cyberlabsofficial/?locale=id_ID&_rdc=2&_rdr#',

            'twitter_url' => 'https://x.com/cyber_labs',

            'instagram_url' => '#',

            'youtube_url' => '#',
        ]);
    }
}