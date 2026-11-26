<?php

namespace App\Http\Controllers;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = [
            ['full_name' => 'Customer One', 'email' => 'customer1@example.com', 'phone' => '0917-000-0001'],
            ['full_name' => 'Customer Two', 'email' => 'customer2@example.com', 'phone' => '0917-000-0002'],
            ['full_name' => 'Customer Three', 'email' => 'customer3@example.com', 'phone' => '0917-000-0003'],
            ['full_name' => 'Customer Four', 'email' => 'customer4@example.com', 'phone' => '0917-000-0004'],
            ['full_name' => 'Customer Five', 'email' => 'customer5@example.com', 'phone' => '0917-000-0005'],
        ];

        return view('customers.index', compact('customers'));
    }
}
