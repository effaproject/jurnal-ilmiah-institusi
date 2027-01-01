<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_user_management(): void
    {
        $user = User::factory()->create();

        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
        $this->get(route('admin.users.create'))->assertRedirect(route('login'));
        $this->post(route('admin.users.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.users.edit', $user))->assertRedirect(route('login'));
        $this->put(route('admin.users.update', $user), [])->assertRedirect(route('login'));
        $this->delete(route('admin.users.destroy', $user))->assertRedirect(route('login'));
    }

    public function test_editor_gets_forbidden_on_every_user_management_route(): void
    {
        $editor = User::factory()->editor()->create();
        $target = User::factory()->create();

        $this->actingAs($editor)
            ->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)
            ->get(route('admin.users.create'))->assertForbidden();
        $this->actingAs($editor)
            ->post(route('admin.users.store'), [
                'name' => 'Penyusup',
                'email' => 'penyusup@kampus.test',
                'role' => 'admin',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])->assertForbidden();
        $this->actingAs($editor)
            ->get(route('admin.users.edit', $target))->assertForbidden();
        $this->actingAs($editor)
            ->put(route('admin.users.update', $target), [
                'name' => 'Diretas',
                'email' => $target->email,
                'role' => 'admin',
            ])->assertForbidden();
        $this->actingAs($editor)
            ->delete(route('admin.users.destroy', $target))->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $target->id, 'role' => $target->role]);
    }

    public function test_admin_can_list_search_filter_role_and_paginate_users(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->count(11)->create();
        $special = User::factory()->editor()->create([
            'name' => 'Editor Khusus',
            'email' => 'editor.khusus@kampus.test',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertViewHas('users', fn ($users) => $users->count() === 10 && $users->total() === 13);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['q' => 'khusus']))
            ->assertOk()
            ->assertSee($special->email);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['role' => 'admin']))
            ->assertOk()
            ->assertSee($admin->email);
    }

    public function test_admin_can_create_user_with_hashed_password(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Editor Baru',
                'email' => 'Editor.Baru@Kampus.Test',
                'role' => 'editor',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status');

        $user = User::query()->where('email', 'editor.baru@kampus.test')->firstOrFail();
        $this->assertSame('editor', $user->role);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_user_creation_validates_unique_email_password_and_role(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['email' => 'sudah@kampus.test']);

        $response = $this->actingAs($admin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'name' => '',
                'email' => 'sudah@kampus.test',
                'role' => 'superuser',
                'password' => 'pendek',
                'password_confirmation' => 'berbeda',
            ]);

        $response->assertRedirect(route('admin.users.create'));
        $response->assertSessionHasErrors(['name', 'email', 'role', 'password']);
    }

    public function test_admin_can_update_user_without_changing_password(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Editor Lama',
                'email' => 'editor.lama@kampus.test',
                'role' => 'editor',
                'password' => 'password-lama-123',
                'password_confirmation' => 'password-lama-123',
            ]);

        $user = User::query()->where('email', 'editor.lama@kampus.test')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => 'Editor Diperbarui',
                'email' => 'editor.lama@kampus.test',
                'role' => 'admin',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status');

        $user->refresh();
        $this->assertSame('Editor Diperbarui', $user->name);
        $this->assertSame('admin', $user->role);
        $this->assertTrue(Hash::check('password-lama-123', $user->password));
    }

    public function test_admin_can_update_user_password(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->editor()->create();

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => $user->name,
                'email' => $user->email,
                'role' => 'editor',
                'password' => 'password-baru-456',
                'password_confirmation' => 'password-baru-456',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertTrue(Hash::check('password-baru-456', $user->fresh()->password));
    }

    public function test_admin_cannot_delete_their_own_account(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'email' => $admin->email]);
    }

    public function test_admin_can_delete_another_user(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $editor))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('users', ['id' => $editor->id]);
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
