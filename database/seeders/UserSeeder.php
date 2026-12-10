<?php
 
namespace Database\Seeders;
 
use App\Models\User;
use Illuminate\Database\Seeder;
 
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin dapur (admin)
        User::updateOrCreate(
            //Akun admin mencari dengan email akun
       [ 'email'    => 'adminankost@gmail.com',
        ],
        //Data yang akan dibuat atau diperbarui.
            [
            'name'     => 'Admin Dapur',
            'password' => 'dapurankost22',   // otomatis di-hash oleh cast 'hashed' pada Model User
            'role'     => 'admin',
        ]
        
        );
 
    }
}
