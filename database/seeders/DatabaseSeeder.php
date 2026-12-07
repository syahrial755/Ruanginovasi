<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@ruanginovasi.test']);

        if (! $admin->exists) {
            $admin->fill([
                'nama' => 'Administrator',
                'username' => 'admin',
                'password' => 'Admin12345', // hanya untuk pengembangan lokal
            ]);
            $admin->role = 'admin';
            $admin->save();
        }
    }
}
