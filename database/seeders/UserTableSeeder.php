<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Usuário',
                'email' => 'user@user.com',
                'password' => Hash::make('password'),
                'type' => 'user'            
            ],
             [
                'name' => 'Usuário',
                'email' => 'userpro@userpro.com',
                'password' => Hash::make('password'),
                'type' => 'userpro'            
            ],
            [
                'name' => 'Empresa',
                'email' => 'company@company.com',
                'password' => Hash::make('password'),
                'type' => 'company'
            
            ],
            [
                'name' => 'Admin',
                'email' => 'adm@adm.com',
                'password' => Hash::make('password'),
                'type' => 'admin'
            ]
        ];

        User::insert($users);
    }
}
