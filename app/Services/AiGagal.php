<?php

namespace App\Services;

use RuntimeException;

/** Kegagalan layanan AI. Pesannya aman ditampilkan ke petani; $detail hanya untuk log. */
class AiGagal extends RuntimeException
{
    public function __construct(string $pesanPengguna, public readonly string $detail = '')
    {
        parent::__construct($pesanPengguna);
    }
}