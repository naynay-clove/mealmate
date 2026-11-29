<?php
require_once __DIR__ . '/../models/PackageModel.php';

$features = [
    [
        'icon' => './assets/svg/bowl.svg',
        'title' => 'Menu Variatif',
        'desc' => 'Setiap hari ada pilihan menu Lezat dan bergizi, dari masakan rumahan hingga favorit anak muda',
    ],
    [
        'icon' => './assets/svg/security.svg',
        'title' => 'Bahan Berkualitas',
        'desc' => 'Menggunakan bahan segar dan diolah dengan standar kebersihan yang baik.',
    ],
    [
        'icon' => './assets/svg/phone.svg',
        'title' => 'Mudah Digunakan',
        'desc' => 'Pesan, bayar, dan pantau pesanan semua dari satu aplikasi. Praktis dan cepat.',
    ],
    [
        'icon' => './assets/svg/clock.svg',
        'title' => 'On-Time',
        'desc' => 'Pesanan selalu tepat waktu, sesuai jadwal',
    ],
];

$steps = [
    [
        'no' => '1',
        'icon' => './assets/svg/docs.svg',
        'title' => 'Pilih Paket Langganan',
        'desc' => 'Jelajahi pilihan paket katering kami dan temukan durasi yang paling pas untuk kebutuhanmu.',
    ],
    [
        'no' => '2',
        'icon' => './assets/svg/calendar.svg',
        'title' => 'Atur Jadwal',
        'desc' => 'Tentukan tanggal dan waktu pemesanan',
    ],
    [
        'no' => '3',
        'icon' => './assets/svg/card.svg',
        'title' => 'Lakukan Pembayaran',
        'desc' => 'Bayar dengan metode yang tersedia',
    ],
    [
        'no' => '4',
        'icon' => './assets/svg/package.svg',
        'title' => 'Pesanan Diproses',
        'desc' => 'Kami masak dengan penuh cinta dan mengirim tepat waktu',
    ],
];

$dbPackages = getPopularPackages(4);
if (!empty($dbPackages)) {
    $packages = [];
    foreach ($dbPackages as $pkg) {
        $formattedDays = ($pkg['applicable_days'] === 'Senin-Minggu') ? 'Senin - Minggu' : 'Senin - Jumat';
        $img = !empty($pkg['image']) ? './assets/img/' . $pkg['image'] : './assets/img/nasi-lemak.webp';
        $packages[] = [
            'id' => (int) $pkg['package_id'],
            'img' => $img,
            'title' => $pkg['package_name'],
            'duration_days' => $pkg['duration_days'] . ' hari',
            'applicable_days' => $formattedDays,
            'description' => $pkg['description'] ?? '',
            'price' => number_format((float) $pkg['price'], 0, ',', '.'),
        ];
    }
} else {
    $packages = array_fill(0, 4, [
        'img' => './assets/img/nasi-lemak.webp',
        'title' => 'Paket Mingguan',
        'duration_days' => '5 hari',
        'applicable_days' => 'Senin - Jumat',
        'description' => 'Makan siang lengkap tiap hari kerja dengan menu berganti, cocok untuk mahasiswa dan pekerja',
        'price' => '125.000',
    ]);
}
$reviews = [
    [
        'name' => 'Nadia Putri',
        'initial_name' => 'NP',
        'review' => 'Rasanya benar-benar seperti masakan rumah sendiri. Menunya variatif tiap hari dan pengantarannya selalu tepat waktu.',
        'rating' => '5',
    ],
    [
        'name' => 'Raka Pratama',
        'initial_name' => 'RP',
        'review' => 'Sangat membantu buat anak kos yang sibuk kuliah. Harga terjangkau, porsinya pas, dan makanannya selalu hangat saat sampai.',
        'rating' => '5',
    ],
    [
        'name' => 'Alya Ramadhani',
        'initial_name' => 'AR',
        'review' => 'Ayam bakar madu dan sop ayam beningnya favorit banget. Sejak langganan MealMate jadi tidak pernah pusing mikir makan siang di kantor.',
        'rating' => '5',
    ],
    [
        'name' => 'Dimas Saputra',
        'initial_name' => 'DS',
        'review' => 'Kemasannya rapi, bersih, dan bumbunya terasa segar tanpa berlebihan. Proses pesan paket mingguan juga gampang banget.',
        'rating' => '5',
    ],
    [
        'name' => 'Siti Rahmawati',
        'initial_name' => 'SR',
        'review' => 'Pilihan menu harian dan mingguan bisa dicek dulu sebelum pesan. Cocok sekali untuk pekerja yang ingin makan sehat dan praktis.',
        'rating' => '5',
    ],
    [
        'name' => 'Kevin Wijaya',
        'initial_name' => 'KW',
        'review' => 'Sudah dua bulan berlangganan paket kantor, belum pernah bosan karena rotasi lauknya selalu beda dan kualitas rasanya konsisten.',
        'rating' => '5',
    ],
    [
        'name' => 'Dewi Anggraini',
        'initial_name' => 'DA',
        'review' => 'Layanan antar pagi selalu datang sebelum jam kerja dimulai. Sayurannya masih segar dan sambalnya mantap.',
        'rating' => '5',
    ],
    [
        'name' => 'Fajar Nugroho',
        'initial_name' => 'FN',
        'review' => 'Sangat direkomendasikan untuk mahasiswa dan karyawan. Hemat waktu, hemat biaya, dan nutrisinya jauh lebih terjaga.',
        'rating' => '5',
    ],
];
shuffle($reviews);

render('customer/home', [
    'title' => 'Beranda - Mealmate',
    'page' => 'home',
    'features' => $features,
    'steps' => $steps,
    'packages' => $packages,
    'reviews' => $reviews,
]);
