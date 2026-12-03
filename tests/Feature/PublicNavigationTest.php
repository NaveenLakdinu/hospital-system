<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_access_public_navbar_pages(): void
    {
        $publicRoutes = [
            'doctors.index',
            'services.video-consult',
            'services.surgeries',
            'pages.providers',
            'pages.security-help',
        ];

        foreach ($publicRoutes as $routeName) {
            $response = $this->get(route($routeName));
            $response->assertStatus(200);
        }
    }

    public function test_guest_is_redirected_to_login_for_authenticated_navbar_routes(): void
    {
        $authRoutes = [
            'lab-tests.index',
            'chatbot.index',
        ];

        foreach ($authRoutes as $routeName) {
            $response = $this->get(route($routeName));
            $response->assertRedirect(route('login'));
        }
    }

    public function test_authenticated_user_can_access_all_seven_navbar_routes(): void
    {
        $user = User::factory()->create([
            'role' => 'patient',
        ]);

        $allNavbarRoutes = [
            'doctors.index',
            'services.video-consult',
            'lab-tests.index',
            'services.surgeries',
            'chatbot.index',
            'pages.providers',
            'pages.security-help',
        ];

        foreach ($allNavbarRoutes as $routeName) {
            $response = $this->actingAs($user)->get(route($routeName));
            $response->assertStatus(200);
        }
    }

    public function test_navigation_component_renders_all_seven_destination_links(): void
    {
        $response = $this->get(route('services.video-consult'));
        $response->assertStatus(200);

        $response->assertSee(route('doctors.index'));
        $response->assertSee(route('services.video-consult'));
        $response->assertSee(route('lab-tests.index'));
        $response->assertSee(route('services.surgeries'));
        $response->assertSee(route('chatbot.index'));
        $response->assertSee(route('pages.providers'));
        $response->assertSee(route('pages.security-help'));
    }
}
