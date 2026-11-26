<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosDatabaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_all_required_pages_are_available(): void
    {
        $this->get('/')->assertOk()->assertSee('Mosaic POS')->assertSee('5');
        $this->get('/about')->assertOk()->assertSee('Migrations')->assertSee('Eloquent');
        $this->get('/customers')->assertOk()->assertSee('Customer accounts')->assertSee('Customer Five');
        $this->get('/users')->assertOk()->assertSee('User accounts')->assertSee('inventory01');
    }

    public function test_seeder_creates_five_records_per_required_table(): void
    {
        $this->assertSame(5, Customer::count());
        $this->assertSame(5, User::count());
    }

    public function test_customer_page_displays_eloquent_records(): void
    {
        $customer = Customer::firstOrFail();

        $this->get('/customers')
            ->assertOk()
            ->assertSee($customer->full_name)
            ->assertSee($customer->email)
            ->assertSee($customer->phone);
    }

    public function test_user_page_displays_eloquent_records(): void
    {
        $user = User::firstOrFail();

        $this->get('/users')
            ->assertOk()
            ->assertSee($user->username)
            ->assertSee($user->full_name);
    }
}
