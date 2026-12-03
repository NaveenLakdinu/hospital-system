<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HealthConcernRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_can_access_all_health_concern_routes(): void
    {
        $user = User::factory()->create();

        $routes = [
            'concerns.pregnancy',
            'concerns.skin',
            'concerns.joint_pain',
            'concerns.cold_cough_fever',
            'concerns.child_feeding',
            'concerns.depression_anxiety',
            'pregnancy.info',
            'skin.info',
            'joint_pain.info',
            'cold_cough_fever.info',
            'child_feeding.info',
            'depression_anxiety.info',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($user)->get(route($route));
            $response->assertOk();
        }
    }

    public function test_unauthenticated_guests_are_redirected_to_login_for_health_concern_routes(): void
    {
        $routes = [
            'concerns.pregnancy',
            'concerns.skin',
            'concerns.joint_pain',
            'concerns.cold_cough_fever',
            'concerns.child_feeding',
            'concerns.depression_anxiety',
        ];

        foreach ($routes as $route) {
            $response = $this->get(route($route));
            $response->assertRedirect(route('login'));
        }
    }
}
