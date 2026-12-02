<?php

namespace App\Filament\Resources\Gurus\Pages;

use App\Filament\Resources\Gurus\GuruResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\User;

class CreateGuru extends CreateRecord
{
    protected static string $resource = GuruResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // 1. Buat Akun User baru
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        // 2. Berikan role 'guru' ke akun tersebut (INI YANG MEMBEDAKAN SISTEM)
        $user->assignRole('guru');

        // 3. Simpan ID user yang baru dibuat ke data profil guru
        $data['user_id'] = $user->id;

        // 4. Hapus data login dari array sebelum disimpan ke tabel gurus
        unset($data['name'], $data['email'], $data['password']);

        return $data;
    }
}