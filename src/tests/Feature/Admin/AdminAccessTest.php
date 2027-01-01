<?php

namespace Tests\Feature\Admin;

use App\Models\Issue;
use App\Models\Journal;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_access_dashboard_with_statistics(): void
    {
        $editor = User::factory()->editor()->create();
        $journal = Journal::factory()->create();
        Issue::factory()->count(2)->create(['journal_id' => $journal->id]);
        Post::factory()->news()->count(3)->create();
        Post::factory()->announcement()->create();

        $response = $this->actingAs($editor)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewIs('admin.dashboard');
        $response->assertViewHas('stats', fn (array $stats): bool => $stats['journals'] === 1
            && $stats['issues'] === 2
            && $stats['news'] === 3
            && $stats['announcements'] === 1);
        $response->assertDontSee('Manajemen Pengguna');
        $response->assertDontSee('Pengaturan Situs');
    }

    public function test_editor_gets_forbidden_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_editor_gets_forbidden_on_site_settings(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.settings.edit'))
            ->assertForbidden();
    }

    public function test_admin_can_access_dashboard_user_management_and_site_settings(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Manajemen Pengguna')
            ->assertSee('Pengaturan Situs');

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Manajemen Pengguna (Sementara)');

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Situs (Sementara)');
    }
}
