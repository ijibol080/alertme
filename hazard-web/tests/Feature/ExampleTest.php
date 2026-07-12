<?php

namespace Tests\Feature;

use App\Models\HazardCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/dashboard');
    }

    public function test_mobile_client_can_create_and_fetch_hazard_reports(): void
    {
        $category = HazardCategory::query()->firstOrCreate([
            'name' => 'Road Hazards',
        ]);

        $createResponse = $this->postJson('/add_hazard.php', [
            'name' => 'Mobile Reporter',
            'category' => $category->name,
            'hazard_detail' => 'Pothole',
            'description' => 'Large pothole near the main gate.',
            'latitude' => 3.139,
            'longitude' => 101.6869,
            'device_info' => 'Android App',
        ]);

        $createResponse
            ->assertCreated()
            ->assertJsonPath('message', 'Success')
            ->assertJsonPath('hazard.user_name', 'Mobile Reporter')
            ->assertJsonPath('hazard.hazard_detail', 'Pothole')
            ->assertJsonPath('hazard.marker_icon', 'pothole')
            ->assertJsonPath('hazard.marker_url', url('markers/pothole.png'));

        $this->assertDatabaseHas('hazards', [
            'user_name' => 'Mobile Reporter',
            'category' => $category->name,
            'hazard_detail' => 'Pothole',
            'description' => 'Large pothole near the main gate.',
        ]);

        $listResponse = $this->getJson('/get_hazards.php');

        $listResponse
            ->assertOk()
            ->assertJsonFragment([
                'user_name' => 'Mobile Reporter',
                'category' => $category->name,
                'hazard_detail' => 'Pothole',
                'marker_icon' => 'pothole',
                'marker_url' => url('markers/pothole.png'),
            ]);
    }

    public function test_mobile_client_can_fetch_hazard_detail_options(): void
    {
        $response = $this->getJson('/get_hazard_details.php');

        $response
            ->assertOk()
            ->assertJsonPath('Environmental Hazards.0', 'Flood')
            ->assertJsonPath('Road Hazards.0', 'Pothole')
            ->assertJsonPath('Building Hazards.0', 'Structural Crack');
    }

    public function test_mobile_submission_accepts_legacy_android_labels(): void
    {
        HazardCategory::query()->firstOrCreate([
            'name' => 'Environmental Hazards',
        ]);

        $response = $this->postJson('/add_hazard.php', [
            'name' => 'Mobile Reporter',
            'category' => 'Enviromental Hazards',
            'hazard_detail' => 'Flood',
            'description' => 'Water level is rising.',
            'latitude' => 6.4493,
            'longitude' => 100.2838,
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('hazard.category', 'Environmental Hazards')
            ->assertJsonPath('hazard.hazard_detail', 'Flood');
    }

    public function test_mobile_client_can_identify_location_name_from_coordinates(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/*' => Http::response([
                'display_name' => 'UiTM Cawangan Perlis Kampus Arau, Arau, Perlis, Malaysia',
                'address' => [
                    'amenity' => 'UiTM Cawangan Perlis Kampus Arau',
                    'town' => 'Arau',
                    'state' => 'Perlis',
                    'country' => 'Malaysia',
                ],
            ]),
        ]);

        $response = $this->getJson('/get_location_name.php?latitude=6.4446&longitude=100.2767');

        $response
            ->assertOk()
            ->assertJsonPath('location_name', 'UiTM Cawangan Perlis Kampus Arau');
    }

}
