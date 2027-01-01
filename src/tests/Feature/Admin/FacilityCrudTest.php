<?php

namespace Tests\Feature\Admin;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FacilityCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_facility_management(): void
    {
        $facility = Facility::factory()->create();

        $this->get(route('admin.facilities.index'))->assertRedirect(route('login'));
        $this->get(route('admin.facilities.create'))->assertRedirect(route('login'));
        $this->post(route('admin.facilities.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.facilities.edit', $facility))->assertRedirect(route('login'));
        $this->put(route('admin.facilities.update', $facility), [])->assertRedirect(route('login'));
        $this->delete(route('admin.facilities.destroy', $facility))->assertRedirect(route('login'));
    }

    public function test_editor_can_list_search_and_paginate_facilities(): void
    {
        $editor = User::factory()->editor()->create();
        Facility::factory()->count(11)->create();
        $target = Facility::factory()->create([
            'name' => 'Laboratorium Robotika',
            'description' => 'Lab untuk riset robotika.',
        ]);

        $this->actingAs($editor)
            ->get(route('admin.facilities.index'))
            ->assertOk()
            ->assertViewHas('facilities', fn ($facilities) => $facilities->count() === 10 && $facilities->total() === 12);

        $this->actingAs($editor)
            ->get(route('admin.facilities.index', ['q' => 'robotika']))
            ->assertOk()
            ->assertSee($target->name);
    }

    public function test_editor_can_create_facility_with_photo(): void
    {
        Storage::fake(config('filesystems.default'));
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('admin.facilities.store'), [
                'name' => 'Galeri Inovasi',
                'description' => 'Ruang pameran hasil riset dan inovasi mahasiswa.',
                'image' => UploadedFile::fake()->image('fasilitas.jpg', 900, 600),
            ])
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('status');

        $facility = Facility::query()->where('name', 'Galeri Inovasi')->firstOrFail();
        $this->assertNotNull($facility->image_path);
        Storage::disk(config('filesystems.default'))->assertExists($facility->image_path);
    }

    public function test_facility_validation_rejects_empty_name_and_description(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)
            ->from(route('admin.facilities.create'))
            ->post(route('admin.facilities.store'), [
                'name' => '',
                'description' => '',
            ]);

        $response->assertRedirect(route('admin.facilities.create'));
        $response->assertSessionHasErrors(['name', 'description']);
    }

    public function test_editor_can_update_facility_and_replace_photo(): void
    {
        Storage::fake(config('filesystems.default'));
        $disk = config('filesystems.default');
        $editor = User::factory()->editor()->create();

        $oldImage = UploadedFile::fake()->image('lama.jpg')->store('facilities', $disk);
        $facility = Facility::factory()->create(['image_path' => $oldImage]);

        $newImage = UploadedFile::fake()->image('baru.webp');

        $this->actingAs($editor)
            ->put(route('admin.facilities.update', $facility), [
                'name' => 'Nama Fasilitas Baru',
                'description' => 'Deskripsi fasilitas yang diperbarui.',
                'image' => $newImage,
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();
        $this->assertSame('Nama Fasilitas Baru', $facility->name);
        $this->assertNotSame($oldImage, $facility->image_path);
        Storage::disk($disk)->assertMissing($oldImage);
        Storage::disk($disk)->assertExists($facility->image_path);
    }

    public function test_editor_can_delete_facility_and_photo(): void
    {
        Storage::fake(config('filesystems.default'));
        $disk = config('filesystems.default');
        $editor = User::factory()->editor()->create();

        $imagePath = UploadedFile::fake()->image('hapus.jpg')->store('facilities', $disk);
        $facility = Facility::factory()->create(['image_path' => $imagePath]);

        $this->actingAs($editor)
            ->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        Storage::disk($disk)->assertMissing($imagePath);
    }
}
