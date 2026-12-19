<?php

return [
    // route null = belum dibuat: tampil "segera" dan tidak bisa diklik.
    'utama' => [
        ['label' => 'Beranda', 'icon' => 'home',  'route' => 'dashboard',    'match' => 'dashboard'],
        ['label' => 'Panen',   'icon' => 'leaf',  'route' => 'panen.index',  'match' => 'panen.*'],
        ['label' => 'Laporan', 'icon' => 'chart', 'route' => 'laporan.index', 'match' => 'laporan.*'],
        ['label' => 'Akun',    'icon' => 'user',  'route' => 'profile.edit', 'match' => 'profile.*'],
    ],

    // Daftar data (kata benda): setiap halamannya punya tombol Tambah.
    'kelola' => [
        ['label' => 'Biaya perawatan', 'route' => 'biaya.index',       'match' => 'biaya.*'],
        ['label' => 'Musim tanam',     'route' => 'musim-tanam.index', 'match' => 'musim-tanam.*'],
        ['label' => 'Lahan saya',      'route' => 'lahan.index',       'match' => 'lahan.*'],
    ],
];