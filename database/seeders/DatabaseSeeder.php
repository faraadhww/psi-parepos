<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role; 
use Illuminate\Support\Facades\Hash; 

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Panggil Role Seeder terlebih dahulu
        $this->call([
            RoleSeeder::class,
        ]);
        
        // Ambil ID Peran
        $userRole = Role::where('name', 'User')->first()->id;
        $wartawanRole = Role::where('name', 'Wartawan')->first()->id;
        $editorRole = Role::where('name', 'Editor')->first()->id;


        User::create([
            'name' => 'General User',
            'email' => 'user@parepos.com',
            'password' => Hash::make('password'), // Password di-hash
            'role_id' => $userRole,
        ]);

        User::create([
            'name' => 'Wartawan Admin',
            'email' => 'wartawan@parepos.com',
            'password' => Hash::make('password'),
            'role_id' => $wartawanRole,
        ]);

        User::create([
            'name' => 'Editor Admin',
            'email' => 'editor@parepos.com',
            'password' => Hash::make('password'),
            'role_id' => $editorRole,
        ]);
    }
}