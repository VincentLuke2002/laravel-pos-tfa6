<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_all_required_pages_are_available(): void
    {
        $this->get('/')->assertOk()->assertSee('Northstar POS');
        $this->get('/about')->assertOk()->assertSee('Four pages');
        $this->get('/customers')->assertOk()->assertSee('Customer Accounts')->assertSee('Customer Five');
        $this->get('/users')->assertOk()->assertSee('User Accounts')->assertSee('stock01');
    }
}
