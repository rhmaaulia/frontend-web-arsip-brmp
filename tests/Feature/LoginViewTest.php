<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginViewTest extends TestCase
{
    public function test_login_page_renders_username_and_password_only(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200)
            ->assertSee('ARSIP BRMP AGROKLIMAT')
            ->assertSee('Username')
            ->assertSee('Password')
            ->assertSee('MASUK')
            ->assertSee('rel="icon"', false)
            ->assertSee('assets/page1/bf2eb.svg')
            ->assertSee('assets/input-data/f5c86.svg')
            ->assertSee('assets/auth/login-bg.jpg')
            ->assertDontSee('Ingat saya')
            ->assertDontSee('Daftar');

        $this->assertFileExists(public_path('assets/auth/login-bg.jpg'));
    }

    public function test_sidebar_logout_links_to_login_page(): void
    {
        $this->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('btnAdminProfile')
            ->assertSee('Administrator Arsip')
            ->assertSee('BRMP Agroklimat')
            ->assertSee(route('login'));
    }
}
