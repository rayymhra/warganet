<?php

namespace App\Providers;

use Illuminate\Support\Facades\Lang;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Nama kolom berbahasa Indonesia untuk pesan validasi
        Lang::addLines([
            'validation.attributes.location' => 'lokasi',
            'validation.attributes.category' => 'kategori',
            'validation.attributes.latitude' => 'lintang',
            'validation.attributes.longitude' => 'bujur',
            'validation.attributes.occurred_at' => 'waktu kejadian',
            'validation.attributes.start_time' => 'jam mulai',
            'validation.attributes.end_time' => 'jam selesai',
            'validation.attributes.operating_hours' => 'jam buka',
            'validation.attributes.is_important' => 'penanda penting',
            'validation.attributes.inquiry_type' => 'jenis pertanyaan',
            'validation.attributes.decision' => 'keputusan',
            'validation.attributes.user_id' => 'akun vendor',
            'validation.attributes.location_label' => 'keterangan lokasi',
        ], 'id');
    }
}
