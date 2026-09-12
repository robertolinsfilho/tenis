<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\CatalogLinker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CatalogSeeder::class);
        app(CatalogLinker::class)->linkAll();

        $user = User::query()->firstOrCreate(
            ['email' => 'demo@kicks.test'],
            [
                'name' => 'Cliente KICKS',
                'phone' => '11999999999',
                'password' => 'password',
            ]
        );

        if (! Hash::check('password', $user->password)) {
            $user->forceFill(['password' => 'password'])->save();
        }

        $this->call(AdminUserSeeder::class);
        $this->call(DemoOrderSeeder::class);
    }
}
