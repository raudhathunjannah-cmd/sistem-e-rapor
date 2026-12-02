<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Role (Gunakan firstOrCreate agar tidak error jika sudah ada)
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'guru']);
        Role::firstOrCreate(['name' => 'kepsek']);
        Role::firstOrCreate(['name' => 'orang_tua']);

        // 2. Buat Akun Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
            ]
        );
        $admin->assignRole('admin');

        // 3. Buat Akun Guru
        $guru = User::firstOrCreate(
            ['email' => 'guru@gmail.com'],
            [
                'name' => 'Guru Kelas',
                'password' => Hash::make('guru123'),
            ]
        );
        $guru->assignRole('guru');

        // 4. Buat Akun Kepsek
        $kepsek = User::firstOrCreate(
            ['email' => 'kepsek@gmail.com'],
            [
                'name' => 'Kepala Sekolah',
                'password' => Hash::make('kepsek123'),
            ]
        );
        $kepsek->assignRole('kepsek');

        // 5. Buat Akun Orang Tua
        $ortu = User::firstOrCreate(
            ['email' => 'ortu@gmail.com'],
            [
                'name' => 'Orang Tua Adi',
                'password' => Hash::make('ortu123'),
            ]
        );
        $ortu->assignRole('orang_tua');
    }
}