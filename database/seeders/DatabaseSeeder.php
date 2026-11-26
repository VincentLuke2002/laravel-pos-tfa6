<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Customer::query()->insert([
            ['full_name' => 'Customer One', 'email' => 'customer1@example.com', 'phone' => '0917-100-0001', 'created_at' => now(), 'updated_at' => now()],
            ['full_name' => 'Customer Two', 'email' => 'customer2@example.com', 'phone' => '0917-100-0002', 'created_at' => now(), 'updated_at' => now()],
            ['full_name' => 'Customer Three', 'email' => 'customer3@example.com', 'phone' => '0917-100-0003', 'created_at' => now(), 'updated_at' => now()],
            ['full_name' => 'Customer Four', 'email' => 'customer4@example.com', 'phone' => '0917-100-0004', 'created_at' => now(), 'updated_at' => now()],
            ['full_name' => 'Customer Five', 'email' => 'customer5@example.com', 'phone' => '0917-100-0005', 'created_at' => now(), 'updated_at' => now()],
        ]);

        User::query()->insert([
            ['username' => 'admin01', 'full_name' => 'Store Administrator', 'created_at' => now(), 'updated_at' => now()],
            ['username' => 'manager01', 'full_name' => 'Operations Manager', 'created_at' => now(), 'updated_at' => now()],
            ['username' => 'cashier01', 'full_name' => 'Primary Cashier', 'created_at' => now(), 'updated_at' => now()],
            ['username' => 'cashier02', 'full_name' => 'Relief Cashier', 'created_at' => now(), 'updated_at' => now()],
            ['username' => 'inventory01', 'full_name' => 'Inventory Clerk', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
