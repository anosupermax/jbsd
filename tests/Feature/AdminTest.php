<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_guests_are_redirected_from_the_admin_area(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.settings.edit'))->assertRedirect(route('admin.login'));
    }

    public function test_administrators_can_sign_in_and_reach_the_dashboard(): void
    {
        $admin = User::factory()->create([
            'name' => 'Site Owner',
            'email' => 'owner@jbsd.test',
            'password' => 'secret-password',
            'is_admin' => true,
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'secret-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Good to see you, Site Owner.');
    }

    public function test_non_administrators_cannot_sign_in(): void
    {
        $user = User::factory()->create([
            'email' => 'visitor@jbsd.test',
            'password' => 'secret-password',
            'is_admin' => false,
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'secret-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_administrators_can_manage_content(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.resources.index', 'services'))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.resources.store', 'services'), [
                'title' => 'Test Service',
                'icon' => 'snowflake',
                'summary' => 'A service created by the test suite.',
                'is_published' => '1',
                'sort_order' => '0',
            ])
            ->assertRedirect(route('admin.resources.index', 'services'));

        $this->assertDatabaseHas('services', [
            'title' => 'Test Service',
            'slug' => 'test-service',
            'is_published' => true,
        ]);

        $sector = $this->actingAs($admin)
            ->post(route('admin.resources.store', 'sectors'), [
                'name' => 'Pharmaceuticals',
                'sort_order' => '3',
            ]);

        $sector->assertRedirect(route('admin.resources.index', 'sectors'));
        $this->assertDatabaseHas('sectors', ['name' => 'Pharmaceuticals']);
    }

    public function test_all_resource_forms_render(): void
    {
        $admin = $this->admin();

        foreach (array_keys(\App\Support\AdminResources::all()) as $resource) {
            $this->actingAs($admin)
                ->get(route('admin.resources.create', $resource))
                ->assertOk();
        }

        $this->actingAs($admin)->get(route('admin.settings.edit'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.inquiries.index'))->assertOk();
    }

    public function test_administrators_can_update_site_settings(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'name' => 'JBSD International',
                'legal_name' => 'JBSD International Ltd',
                'tagline' => 'Engineering cold.',
                'description' => 'Cold rooms and climate systems.',
                'bn' => '2527854',
                'crbn' => '690186',
                'founded' => '2017',
                'hero_line_1' => 'Engineering cold.',
                'hero_line_2' => 'Preserving freshness.',
                'hero_description' => 'Cold rooms, ice block machines and climate systems.',
                'about_story_1' => 'JBSD builds cold rooms in Nigeria.',
                'primary_phone' => '08036572584',
                'primary_phone_display' => '0803 657 2584',
                'primary_email' => 'jbsdintl@protonmail.com',
                'phones' => "08036572584\n08091306736",
                'emails' => "jbsdintl@protonmail.com\njbsdintl@gmail.com",
                'ticker' => "Cold rooms\nHVAC",
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertSame('JBSD International Ltd', Setting::where('key', 'legal_name')->value('value'));
    }
}
