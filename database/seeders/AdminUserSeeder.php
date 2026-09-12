<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@vsimports.test'],
            [
                'name' => 'Administrador',
                'phone' => '11988888888',
                'password' => 'password',
            ]
        );

        $admin->forceFill(['is_admin' => true])->save();

        if (! Hash::check('password', $admin->password)) {
            $admin->forceFill(['password' => 'password'])->save();
        }
    }
}
