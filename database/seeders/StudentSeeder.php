<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::create([
            'nim' => '001',
            'name' => 'Aura Iftitah',
            'email' => 'aura@gmail.com',
            'address' => 'Jakarta',
            'phone' => '081234567890',
        ]);

        Student::create([
            'nim' => '002',
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'address' => 'Bandung',
            'phone' => '082345678901',
        ]);

        Student::create([
            'nim' => '003',
            'name' => 'Siti Aminah',
            'email' => 'siti@gmail.com',
            'address' => 'Surabaya',
            'phone' => '083456789012',
        ]);
    }
}
