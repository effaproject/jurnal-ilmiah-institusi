<?php

namespace Tests\Feature\Admin;

use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFormPagesRenderTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_render_all_create_and_edit_forms(): void
    {
        $admin = User::factory()->admin()->create();

        $post = Post::factory()->create();
        $program = StudyProgram::factory()->create();
        $facility = Facility::factory()->create();
        $user = User::factory()->editor()->create();

        $this->actingAs($admin);

        $this->get(route('admin.posts.create'))->assertOk()->assertSee('Simpan Informasi');
        $this->get(route('admin.posts.edit', $post))->assertOk()->assertSee('Perbarui Informasi');

        $this->get(route('admin.study-programs.create'))->assertOk()->assertSee('Simpan Program Studi');
        $this->get(route('admin.study-programs.edit', $program))->assertOk()->assertSee('Perbarui Program Studi');

        $this->get(route('admin.facilities.create'))->assertOk()->assertSee('Simpan Fasilitas');
        $this->get(route('admin.facilities.edit', $facility))->assertOk()->assertSee('Perbarui Fasilitas');

        $this->get(route('admin.users.create'))->assertOk()->assertSee('Simpan Pengguna');
        $this->get(route('admin.users.edit', $user))->assertOk()->assertSee('Perbarui Pengguna');

        $this->get(route('admin.settings.edit'))->assertOk()->assertSee('Simpan Pengaturan');
    }

    public function test_editor_can_render_content_forms_but_not_administration_forms(): void
    {
        $editor = User::factory()->editor()->create();

        $post = Post::factory()->create();
        $program = StudyProgram::factory()->create();
        $facility = Facility::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($editor);

        $this->get(route('admin.posts.create'))->assertOk();
        $this->get(route('admin.posts.edit', $post))->assertOk();
        $this->get(route('admin.study-programs.create'))->assertOk();
        $this->get(route('admin.study-programs.edit', $program))->assertOk();
        $this->get(route('admin.facilities.create'))->assertOk();
        $this->get(route('admin.facilities.edit', $facility))->assertOk();

        $this->get(route('admin.users.create'))->assertForbidden();
        $this->get(route('admin.users.edit', $user))->assertForbidden();
        $this->get(route('admin.settings.edit'))->assertForbidden();
    }
}
