<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_frontend_home_page_returns_200(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_frontend_about_page_returns_200(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
    }

    public function test_frontend_services_page_returns_200(): void
    {
        $response = $this->get('/services');
        $response->assertStatus(200);
    }

    public function test_frontend_contact_page_returns_200(): void
    {
        $response = $this->get('/contact');
        $response->assertStatus(200);
    }

    public function test_admin_dashboard_returns_200(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Bharat ERP Suite');
        $response->assertSee('Anjali Enterprises');
    }
}
