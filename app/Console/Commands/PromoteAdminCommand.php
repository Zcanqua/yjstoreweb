<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class PromoteAdminCommand extends Command
{
    protected $signature = 'admin:promote {email : Email akun pengguna yang akan dijadikan admin}';

    protected $description = 'Promosikan akun pengguna yang sudah terdaftar menjadi admin';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (!$user) {
            $this->error('Akun tidak ditemukan. Daftarkan akun terlebih dahulu.');

            return self::FAILURE;
        }

        if ($user->role === 'admin') {
            $this->info('Akun tersebut sudah memiliki role admin.');

            return self::SUCCESS;
        }

        if (!$this->confirm("Jadikan {$user->email} sebagai admin?")) {
            $this->warn('Promosi admin dibatalkan.');

            return self::SUCCESS;
        }

        $user->forceFill(['role' => 'admin'])->save();
        $this->info("{$user->email} sekarang memiliki role admin.");

        return self::SUCCESS;
    }
}
