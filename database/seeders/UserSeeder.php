<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@goudendraak.nl',
            'password' => Hash::make('test'),
            'role' => UserRole::ADMIN,
            'table_id' => 1
        ]);

        User::updateOrCreate([
            'email' => 'employee@goudendraak.nl',
            'password' => Hash::make('test'),
            'role' => UserRole::EMPLOYEE,
            'table_id' => 2
        ]);
    }
}
