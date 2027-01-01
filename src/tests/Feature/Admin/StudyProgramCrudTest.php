<?php

namespace Tests\Feature\Admin;

use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudyProgramCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_study_program_management(): void
    {
        $program = StudyProgram::factory()->create();

        $this->get(route('admin.study-programs.index'))->assertRedirect(route('login'));
        $this->get(route('admin.study-programs.create'))->assertRedirect(route('login'));
        $this->post(route('admin.study-programs.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.study-programs.edit', $program))->assertRedirect(route('login'));
        $this->put(route('admin.study-programs.update', $program), [])->assertRedirect(route('login'));
        $this->delete(route('admin.study-programs.destroy', $program))->assertRedirect(route('login'));
    }

    public function test_editor_can_list_search_filter_level_and_paginate(): void
    {
        $editor = User::factory()->editor()->create();
        StudyProgram::factory()->count(11)->create(['level' => 'D3']);
        $target = StudyProgram::factory()->create([
            'name' => 'Teknik Pertambangan',
            'level' => 'S1',
            'description' => 'Program studi pertambangan.',
        ]);

        $this->actingAs($editor)
            ->get(route('admin.study-programs.index'))
            ->assertOk()
            ->assertViewHas('studyPrograms', fn ($programs) => $programs->count() === 10 && $programs->total() === 12);

        $this->actingAs($editor)
            ->get(route('admin.study-programs.index', ['q' => 'pertambangan']))
            ->assertOk()
            ->assertSee($target->name);

        $this->actingAs($editor)
            ->get(route('admin.study-programs.index', ['level' => 'S1']))
            ->assertOk()
            ->assertSee($target->name);
    }

    public function test_editor_can_create_program_with_image_and_unique_slug(): void
    {
        Storage::fake(config('filesystems.default'));
        $editor = User::factory()->editor()->create();

        $payload = [
            'name' => 'Teknik Informatika',
            'level' => 'D3',
            'description' => 'Program studi diploma tiga teknik informatika.',
            'image' => UploadedFile::fake()->image('prodi.jpg', 800, 450),
        ];

        $this->actingAs($editor)
            ->post(route('admin.study-programs.store'), $payload)
            ->assertRedirect(route('admin.study-programs.index'))
            ->assertSessionHas('status');

        $program = StudyProgram::query()->where('slug', 'teknik-informatika')->firstOrFail();
        $this->assertSame('D3', $program->level);
        $this->assertNotNull($program->image_path);
        Storage::disk(config('filesystems.default'))->assertExists($program->image_path);

        unset($payload['image']);
        $this->actingAs($editor)
            ->post(route('admin.study-programs.store'), $payload)
            ->assertRedirect(route('admin.study-programs.index'));

        $this->assertDatabaseHas('study_programs', ['slug' => 'teknik-informatika-2']);
    }

    public function test_study_program_validation_rejects_empty_required_fields(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)
            ->from(route('admin.study-programs.create'))
            ->post(route('admin.study-programs.store'), [
                'name' => '',
                'level' => '',
                'description' => '',
            ]);

        $response->assertRedirect(route('admin.study-programs.create'));
        $response->assertSessionHasErrors(['name', 'level', 'description']);
    }

    public function test_editor_can_update_program_name_slug_and_image(): void
    {
        Storage::fake(config('filesystems.default'));
        $disk = config('filesystems.default');
        $editor = User::factory()->editor()->create();

        $oldImage = UploadedFile::fake()->image('lama.jpg')->store('study-programs', $disk);
        $program = StudyProgram::factory()->create([
            'name' => 'Nama Lama',
            'slug' => 'nama-lama',
            'image_path' => $oldImage,
        ]);

        $newImage = UploadedFile::fake()->image('baru.png');

        $this->actingAs($editor)
            ->put(route('admin.study-programs.update', $program), [
                'name' => 'Nama Baru Program',
                'level' => 'S2',
                'description' => 'Deskripsi baru.',
                'image' => $newImage,
            ])
            ->assertRedirect(route('admin.study-programs.index'));

        $program->refresh();
        $this->assertSame('nama-baru-program', $program->slug);
        $this->assertSame('S2', $program->level);
        $this->assertNotSame($oldImage, $program->image_path);
        Storage::disk($disk)->assertMissing($oldImage);
        Storage::disk($disk)->assertExists($program->image_path);
    }

    public function test_editor_can_delete_program_and_image(): void
    {
        Storage::fake(config('filesystems.default'));
        $disk = config('filesystems.default');
        $editor = User::factory()->editor()->create();

        $imagePath = UploadedFile::fake()->image('hapus.jpg')->store('study-programs', $disk);
        $program = StudyProgram::factory()->create(['image_path' => $imagePath]);

        $this->actingAs($editor)
            ->delete(route('admin.study-programs.destroy', $program))
            ->assertRedirect(route('admin.study-programs.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
        Storage::disk($disk)->assertMissing($imagePath);
    }
}
