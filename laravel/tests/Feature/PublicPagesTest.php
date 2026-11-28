<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_is_visible(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_login_page_is_visible(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_ppid_page_is_visible(): void
    {
        $this->get('/ppid')->assertOk();
    }

    public function test_search_page_is_visible(): void
    {
        $this->get('/pencarian?q=patroli')->assertOk();
    }

    public function test_robots_is_visible(): void
    {
        $this->get('/robots.txt')->assertOk();
    }

    public function test_sitemap_is_visible(): void
    {
        $this->get('/sitemap.xml')->assertOk();
    }

    public function test_admin_requires_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }
}
