<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('profil_perusahaans', function (Blueprint $table) {
            $table->id();

            $table->string('nama_perusahaan');
            $table->string('logo')->nullable();

            $table->string('hero_title');
            $table->text('hero_subtitle');
            $table->string('hero_image');

            $table->string('banner_image');

            $table->text('tentang_singkat');
            $table->longText('tentang_lengkap');

            $table->text('visi');
            $table->longText('misi');

            $table->text('alamat');
            $table->string('telepon');
            $table->string('email');
            $table->text('google_maps_url');

            $table->text('footer_description');
            
            $table->string('facebook_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('youtube_url')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profil_perusahaans');
    }
};
