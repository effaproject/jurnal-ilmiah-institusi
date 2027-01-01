<?php

namespace Tests\Feature\Admin;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_site_settings(): void
    {
        $this->get(route('admin.settings.edit'))->assertRedirect(route('login'));
        $this->put(route('admin.settings.update'), [])->assertRedirect(route('login'));
    }

    public function test_editor_gets_forbidden_on_site_settings(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.settings.edit'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->put(route('admin.settings.update'), ['site_name' => 'Diretas'])
            ->assertForbidden();

        $this->assertDatabaseMissing('site_settings', ['key' => 'site_name', 'value' => 'Diretas']);
    }

    public function test_admin_can_view_settings_form_with_existing_values(): void
    {
        SiteSetting::setValue('site_name', 'Portal Uji Coba');
        SiteSetting::setValue('vision', 'Visi uji coba.');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Portal Uji Coba')
            ->assertSee('Visi uji coba.')
            ->assertSee('Simpan Pengaturan');
    }

    public function test_admin_can_update_all_site_settings(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'site_name' => 'Portal Baru Institusi',
            'hero_title' => 'Judul Hero Baru',
            'hero_subtitle' => 'Subjudul hero baru.',
            'hero_cta_label' => 'Jelajahi',
            'welcome_title' => 'Sambutan Rektor',
            'welcome_message' => 'Isi sambutan baru.',
            'vision' => 'Visi baru institusi.',
            'mission' => "Misi satu.\nMisi dua.",
            'footer_address' => 'Jl. Kampus No. 1',
            'footer_email' => 'kontak@kampus.ac.id',
            'footer_phone' => '0812-3456-7890',
            'footer_copyright' => '© 2027 Kampus',
        ];

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), $payload)
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHas('status');

        foreach ($payload as $key => $value) {
            $this->assertDatabaseHas('site_settings', ['key' => $key, 'value' => $value]);
        }

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Portal Baru Institusi')
            ->assertSee('Judul Hero Baru');
    }

    public function test_settings_validation_requires_site_name_and_valid_email(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), [
                'site_name' => '',
                'footer_email' => 'bukan-email',
            ]);

        $response->assertRedirect(route('admin.settings.edit'));
        $response->assertSessionHasErrors(['site_name', 'footer_email']);
    }
}
