<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminProdiSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin.prodi@nexora.test'],
            [
                'name' => 'Admin Prodi NEXORA',
                'password' => Hash::make('NexoraAdmin2026!'),
                'role' => 'admin_prodi',
                'jenis_talenta' => null,
            ]
        );
    }
}
