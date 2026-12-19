<?php

return [
    // Menu petani. route null = belum dibuat: tampil "segera" dan tidak bisa diklik.
    'utama' => [
        ['label' => 'Beranda', 'icon' => 'home',  'route' => 'dashboard',     'match' => 'dashboard'],
        ['label' => 'Panen',   'icon' => 'leaf',  'route' => 'panen.index',   'match' => 'panen.*'],
        ['label' => 'Laporan', 'icon' => 'chart', 'route' => 'laporan.index', 'match' => 'laporan.*'],
        ['label' => 'Akun',    'icon' => 'user',  'route' => 'profile.edit',  'match' => 'profile.*'],
    ],

    // Daftar data petani (kata benda): setiap halamannya punya tombol Tambah.
    'kelola' => [
        ['label' => 'Biaya perawatan', 'route' => 'biaya.index',       'match' => 'biaya.*'],
        ['label' => 'Musim tanam',     'route' => 'musim-tanam.index', 'match' => 'musim-tanam.*'],
        ['label' => 'Lahan saya',      'route' => 'lahan.index',       'match' => 'lahan.*'],
    ],

    // Menu admin.
    'admin' => [
        ['label' => 'Ringkasan', 'icon' => 'home',     'route' => 'admin.index',          'match' => 'admin.index'],
        ['label' => 'Pengguna',  'icon' => 'pengguna', 'route' => 'admin.pengguna.index', 'match' => 'admin.pengguna.*'],
        ['label' => 'Log AI',    'icon' => 'log',      'route' => 'admin.log-ai.index',   'match' => 'admin.log-ai.*'],
        ['label' => 'Akun',      'icon' => 'user',      'route' => 'profile.edit',         'match' => 'profile.*'],
    ],
];