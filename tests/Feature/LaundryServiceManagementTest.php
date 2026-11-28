<?php

namespace Tests\Feature;

use App\Models\LaundryService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaundryServiceManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_service(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('services.store'), [
            'name' => 'Cuci Cepat',
            'price_per_kg' => 12500,
            'description' => 'Layanan prioritas.',
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('services.index'));
        $this->assertDatabaseHas('laundry_services', [
            'name' => 'Cuci Cepat',
            'price_per_kg' => 12500,
            'is_active' => 1,
        ]);
    }

    public function test_petugas_cannot_create_service(): void
    {
        $petugas = User::factory()->petugas()->create();

        $response = $this->actingAs($petugas)->post(route('services.store'), [
            'name' => 'Cuci Cepat',
            'price_per_kg' => 12500,
            'is_active' => 1,
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseCount('laundry_services', 0);
    }

    public function test_duplicate_service_name_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $service = LaundryService::factory()->create(['name' => 'Cuci Kering']);

        $response = $this->actingAs($admin)->post(route('services.store'), [
            'name' => $service->name,
            'price_per_kg' => 8000,
            'is_active' => 1,
        ]);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('laundry_services', 1);
    }

    public function test_admin_can_deactivate_service(): void
    {
        $admin = User::factory()->admin()->create();
        $service = LaundryService::factory()->create(['is_active' => true]);

        $this->actingAs($admin)->delete(route('services.destroy', $service));

        $this->assertDatabaseHas('laundry_services', [
            'id' => $service->id,
            'is_active' => 0,
        ]);
    }
}
