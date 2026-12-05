<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Jangan mengubah akun Admin yang sudah ada.
        if (
            User::where(
                'role',
                User::ROLE_ADMIN
            )->exists()
        ) {
            return;
        }

        // Konfigurasi akun Admin untuk instalasi baru.
        $name = env('INITIAL_ADMIN_NAME');
        $email = env('INITIAL_ADMIN_EMAIL');
        $password = env('INITIAL_ADMIN_PASSWORD');

        if (!$name || !$email || !$password) {
            throw new RuntimeException(
                'Belum ada akun admin. Isi INITIAL_ADMIN_NAME, '
                . 'INITIAL_ADMIN_EMAIL, dan INITIAL_ADMIN_PASSWORD '
                . 'pada .env sebelum menjalankan UserSeeder.'
            );
        }

        if (strlen($password) < 12) {
            throw new RuntimeException(
                'INITIAL_ADMIN_PASSWORD harus minimal 12 karakter.'
            );
        }

        if (User::where('email', $email)->exists()) {
            throw new RuntimeException(
                'INITIAL_ADMIN_EMAIL sudah digunakan oleh akun lain.'
            );
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => User::ROLE_ADMIN,
        ]);
    }
}
