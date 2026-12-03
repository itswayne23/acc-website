<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AxomSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_spa_root_renders_vue_mount(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('<div id="app"></div>', false);
        $response->assertSee('AXOM ISPL');
    }

    public function test_home_data_api_returns_seeded_plans_and_services(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->getJson('/api/home-data');

        $response->assertOk()
            ->assertJsonCount(12, 'plans')
            ->assertJsonCount(4, 'services')
            ->assertJsonCount(3, 'audiences')
            ->assertJsonCount(3, 'differences')
            ->assertJsonPath('contact.email', 'support@axom.co.in');
    }

    public function test_plans_api_filters_by_category(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->getJson('/api/plans?category=semi_annual');

        $response->assertOk()
            ->assertJsonCount(4, 'plans');
    }

    public function test_inquiry_can_be_submitted(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->postJson('/api/inquiries', [
            'full_name' => 'Anurag Das',
            'phone' => '9864012345',
            'email' => 'anurag@example.com',
            'city_area' => 'Ulubari, Guwahati',
            'service_type' => 'Broadband',
            'plan_id' => 3,
        ]);

        $response->assertCreated()
            ->assertJsonPath('inquiry.full_name', 'Anurag Das');

        $this->assertDatabaseHas('inquiries', [
            'full_name' => 'Anurag Das',
            'city_area' => 'Ulubari, Guwahati',
            'service_type' => 'Broadband',
        ]);
    }

    public function test_admin_inquiries_requires_authentication(): void
    {
        $this->getJson('/api/admin/inquiries')->assertUnauthorized();
    }

    public function test_admin_can_login_list_and_update_inquiry_status(): void
    {
        $this->seed(DatabaseSeeder::class);

        $inquiry = Inquiry::create([
            'full_name' => 'Bikash Baruah',
            'phone' => '9864098765',
            'city_area' => 'Zoo Road, Guwahati',
            'service_type' => 'Broadband',
            'plan_id' => 3,
        ]);

        $this->postJson('/api/admin/login', [
            'email' => 'admin@axom.co.in',
            'password' => 'AxomAdmin@2026',
        ])->assertOk()->assertJsonPath('user.email', 'admin@axom.co.in');

        $this->getJson('/api/admin/inquiries')
            ->assertOk()
            ->assertJsonCount(1, 'inquiries');

        $this->patchJson("/api/admin/inquiries/{$inquiry->id}", [
            'status' => 'scheduled',
        ])->assertOk()->assertJsonPath('inquiry.status', 'scheduled');

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => 'scheduled',
        ]);
    }
}
