<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Product;
use Tests\TestCase;

class OfficePortalTest extends TestCase
{
    public function test_the_login_page_is_clean(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Sign in')
            ->assertSee('Aatrangi Admin')
            ->assertSee('admin@aatrangi.test');
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('products.index'))->assertRedirect(route('login'));
    }

    public function test_staff_can_open_the_dashboard(): void
    {
        $this->from(route('login'))->post(route('login.store'), [
            'email' => 'admin@aatrangi.test',
            'password' => 'aatrangi123',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Products');
    }

    public function test_products_read_prisma_catalog(): void
    {
        $admin = Admin::query()->where('email', 'admin@aatrangi.test')->firstOrFail();

        $this->actingAs($admin)->get(route('products.index'))
            ->assertOk()
            ->assertSee('Products');

        if (Product::query()->exists()) {
            $this->actingAs($admin)->get(route('products.index'))
                ->assertSee(Product::query()->orderBy('name')->value('name'));
        }
    }

    public function test_settings_read_store_meta(): void
    {
        $admin = Admin::query()->where('email', 'admin@aatrangi.test')->firstOrFail();

        $this->actingAs($admin)->get(route('settings.edit'))
            ->assertOk()
            ->assertSee('Stay Weird. Stay Aatrangi.');
    }
}
