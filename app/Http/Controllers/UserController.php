<?php

namespace App\Http\Controllers;

class UserController extends Controller
{
    public function index()
    {
        $users = [
            ['username' => 'admin01', 'full_name' => 'Store Administrator', 'role' => 'Administrator'],
            ['username' => 'manager01', 'full_name' => 'Store Manager', 'role' => 'Manager'],
            ['username' => 'cashier01', 'full_name' => 'Cashier One', 'role' => 'Cashier'],
            ['username' => 'cashier02', 'full_name' => 'Cashier Two', 'role' => 'Cashier'],
            ['username' => 'stock01', 'full_name' => 'Stock Clerk', 'role' => 'Inventory Staff'],
        ];

        return view('users.index', compact('users'));
    }
}
