<?php

return [
    'schedule_categories' => ['Kebersihan', 'Kesehatan', 'Rapat Warga', 'Kegiatan Warga', 'Ronda / Keamanan', 'Lainnya'],
    'announcement_categories' => ['Umum', 'Kegiatan Warga', 'Kesehatan', 'Keamanan', 'Iuran & Keuangan', 'Lainnya'],
    'business_categories' => ['Makanan & Minuman', 'Warung & Sembako', 'Jasa & Perbaikan', 'Kesehatan', 'Pendidikan', 'Lainnya'],
    // kunci = kode yang dipakai AI (jangan diubah), nilai = tulisan untuk warga
    'incident' => ['flood' => 'Banjir', 'fire' => 'Kebakaran', 'fallen_tree' => 'Pohon Tumbang',
                   'road_damage' => 'Jalan Rusak', 'power_outage' => 'Listrik Padam', 'other' => 'Lainnya'],
    'report_status' => ['pending' => 'Menunggu diperiksa', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak', 'resolved' => 'Selesai'],
    'service_types' => ['fixed' => 'Tetap (punya alamat/lokasi usaha)', 'mobile' => 'Keliling (berpindah-pindah)'],

    // ---- Fitur vendor ----
    'availability' => ['available' => 'Tersedia', 'taking_break' => 'Sedang Istirahat', 'unavailable' => 'Tidak Tersedia'],
    'inquiry_types' => [
        'still_selling'     => 'Apakah masih berjualan?',
        'product_available' => 'Apakah produk ini masih tersedia?',
        'place_order'       => 'Saya ingin memesan',
        'delivery_request'  => 'Apakah bisa diantar ke tempat saya?',
    ],
    'poke_status' => ['pending' => 'Menunggu', 'accepted' => 'Diterima', 'declined' => 'Ditolak', 'cancelled' => 'Dibatalkan', 'expired' => 'Kedaluwarsa'],
    'checkin_hours' => 2,     // lokasi check-in dianggap terkini selama jam ini
    'chat_enabled' => true,   // set false jika chat belum dipakai
];
