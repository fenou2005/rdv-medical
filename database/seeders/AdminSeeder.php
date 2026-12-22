<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@medirdv.com']);
        $admin->forceFill(['name' => 'Administrateur', 'password' => Hash::make('Admin@2026'), 'is_admin' => true])->save();
    }
}
