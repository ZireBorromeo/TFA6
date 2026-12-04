<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;

class PosDataSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['full_name' => 'Alex Rivera', 'email' => 'alex.rivera@example.com', 'phone' => '0917-111-0001'],
            ['full_name' => 'Bianca Santos', 'email' => 'bianca.santos@example.com', 'phone' => '0917-111-0002'],
            ['full_name' => 'Carlos Mendoza', 'email' => 'carlos.mendoza@example.com', 'phone' => '0917-111-0003'],
            ['full_name' => 'Diana Cruz', 'email' => 'diana.cruz@example.com', 'phone' => '0917-111-0004'],
            ['full_name' => 'Ethan Reyes', 'email' => 'ethan.reyes@example.com', 'phone' => '0917-111-0005'],
        ];

        foreach ($customers as $customer) {
            Customer::firstOrCreate(['email' => $customer['email']], $customer);
        }

        $users = [
            ['username' => 'admin_01', 'full_name' => 'Nora Sterling'],
            ['username' => 'cashier_01', 'full_name' => 'Liam Navarro'],
            ['username' => 'cashier_02', 'full_name' => 'Sofia Bautista'],
            ['username' => 'inv_01', 'full_name' => 'Marco Villanueva'],
            ['username' => 'sup_01', 'full_name' => 'Hannah Lim'],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(['username' => $user['username']], $user);
        }
    }
}