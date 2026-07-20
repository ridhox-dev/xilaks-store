<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin Xilaks',
            'email' => 'admin@xilaks.com',
            'password' => Hash::make('xilaksadmin123'),
        ]);
    }
}