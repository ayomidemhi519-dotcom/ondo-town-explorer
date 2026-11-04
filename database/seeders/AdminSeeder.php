<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'ayomidemhi519@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('Admin1234'),
            ]
        );
    }
}
