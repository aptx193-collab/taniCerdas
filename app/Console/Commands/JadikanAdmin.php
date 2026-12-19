<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class JadikanAdmin extends Command
{
    protected $signature = 'tani:admin
        {email : Email akun}
        {--nama= : Nama untuk akun baru}
        {--sandi= : Kata sandi, wajib untuk akun baru (minimal 8 karakter)}
        {--paksa : Lewati konfirmasi}';

    protected $description = 'Jadikan akun sebagai admin, atau buat akun admin baru';

    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Format email tidak valid.');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            if ($user->adalahAdmin()) {
                $this->info("{$email} sudah menjadi admin.");

                return self::SUCCESS;
            }

            if ($user->lahan()->exists() && ! $this->option('paksa')
                && ! $this->confirm("{$email} punya data lahan sebagai petani. Akun admin tidak memakai fitur petani. Tetap jadikan admin?")) {
                $this->warn('Dibatalkan.');

                return self::FAILURE;
            }

            $user->forceFill(['role' => 'admin'])->save();
            $this->info("{$email} sekarang admin.");

            return self::SUCCESS;
        }

        $sandi = (string) $this->option('sandi');

        if (mb_strlen($sandi) < 8) {
            $this->error('Akun baru memerlukan --sandi minimal 8 karakter.');

            return self::FAILURE;
        }

        $baru = new User([
            'name' => $this->option('nama') ?: 'Admin taniCerdas',
            'email' => $email,
            'password' => $sandi,
        ]);
        $baru->forceFill(['role' => 'admin'])->save();

        $this->info("Akun admin {$email} dibuat.");

        return self::SUCCESS;
    }
}