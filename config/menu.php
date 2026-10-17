<?php

return [
    ['label' => 'Beranda', 'icon' => 'home',  'route' => 'dashboard',    'match' => 'dashboard'],
    ['label' => 'Panen',   'icon' => 'leaf',  'route' => null,           'match' => 'panen.*'],
    ['label' => 'Laporan', 'icon' => 'chart', 'route' => null,           'match' => 'laporan.*'],
    ['label' => 'Akun',    'icon' => 'user',  'route' => 'profile.edit', 'match' => 'profile.*'],
];