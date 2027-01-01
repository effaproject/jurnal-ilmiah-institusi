<?php

namespace Tests\Feature\Admin;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_post_management(): void
    {
        $post = Post::factory()->create();

        $this->get(route('admin.posts.index'))->assertRedirect(route('login'));
        $this->get(route('admin.posts.create'))->assertRedirect(route('login'));
        $this->post(route('admin.posts.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.posts.edit', $post))->assertRedirect(route('login'));
        $this->put(route('admin.posts.update', $post), [])->assertRedirect(route('login'));
        $this->delete(route('admin.posts.destroy', $post))->assertRedirect(route('login'));
    }

    public function test_editor_can_list_filter_and_paginate_posts(): void
    {
        $editor = User::factory()->editor()->create();
        Post::factory()->news()->count(11)->create();

        $this->actingAs($editor)
            ->get(route('admin.posts.index'))
            ->assertOk()
            ->assertViewHas('posts', fn ($posts) => $posts->count() === 10 && $posts->total() === 11);

        Post::factory()->announcement()->create(['title' => 'Pengumuman Kelulusan']);
        Post::factory()->news()->draft()->create(['title' => 'Berita Draf Rahasia']);

        $this->actingAs($editor)
            ->get(route('admin.posts.index', ['type' => 'announcement']))
            ->assertOk()
            ->assertViewHas('posts', fn ($posts) => $posts->total() === 1);

        $this->actingAs($editor)
            ->get(route('admin.posts.index', ['status' => 'draft']))
            ->assertOk()
            ->assertViewHas('posts', fn ($posts) => $posts->total() === 1);

        $this->actingAs($editor)
            ->get(route('admin.posts.index', ['q' => 'kelulusan']))
            ->assertOk()
            ->assertSee('Pengumuman Kelulusan');
    }

    public function test_editor_can_create_published_post_with_image_and_unique_slug(): void
    {
        Storage::fake(config('filesystems.default'));
        $editor = User::factory()->editor()->create();

        $payload = [
            'type' => 'news',
            'title' => 'Mahasiswa Informatika Juara Hackathon',
            'body' => 'Tim mahasiswa meraih juara pertama dalam hackathon nasional.',
            'published_at' => '2026-05-10',
            'image' => UploadedFile::fake()->image('berita.jpg', 800, 450),
            'is_published' => '1',
        ];

        $this->actingAs($editor)
            ->post(route('admin.posts.store'), $payload)
            ->assertRedirect(route('admin.posts.index'))
            ->assertSessionHas('status');

        $post = Post::query()->where('slug', 'mahasiswa-informatika-juara-hackathon')->firstOrFail();
        $this->assertSame('news', $post->type);
        $this->assertSame('2026-05-10', $post->published_at->format('Y-m-d'));
        $this->assertNotNull($post->image_path);
        Storage::disk(config('filesystems.default'))->assertExists($post->image_path);

        // Judul sama -> slug otomatis diberi akhiran -2
        unset($payload['image']);
        $this->actingAs($editor)
            ->post(route('admin.posts.store'), $payload)
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', ['slug' => 'mahasiswa-informatika-juara-hackathon-2']);
    }

    public function test_post_without_publish_flag_is_saved_as_draft(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('admin.posts.store'), [
                'type' => 'announcement',
                'title' => 'Pengumuman Internal',
                'body' => 'Isi pengumuman internal.',
                'published_at' => '',
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->where('slug', 'pengumuman-internal')->firstOrFail();
        $this->assertNull($post->published_at);
    }

    public function test_post_validation_rejects_invalid_data(): void
    {
        Storage::fake(config('filesystems.default'));
        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)
            ->from(route('admin.posts.create'))
            ->post(route('admin.posts.store'), [
                'type' => 'artikel',
                'title' => '',
                'body' => '',
                'published_at' => 'bukan-tanggal',
                'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ]);

        $response->assertRedirect(route('admin.posts.create'));
        $response->assertSessionHasErrors(['type', 'title', 'body', 'published_at', 'image']);
    }

    public function test_editor_can_update_post_change_slug_publish_state_and_image(): void
    {
        Storage::fake(config('filesystems.default'));
        $disk = config('filesystems.default');
        $editor = User::factory()->editor()->create();

        $oldImage = UploadedFile::fake()->image('lama.jpg')->store('posts', $disk);
        $post = Post::factory()->news()->create([
            'title' => 'Judul Lama',
            'slug' => 'judul-lama',
            'image_path' => $oldImage,
            'published_at' => now(),
        ]);

        $newImage = UploadedFile::fake()->image('baru.webp', 800, 450);

        $this->actingAs($editor)
            ->put(route('admin.posts.update', $post), [
                'type' => 'announcement',
                'title' => 'Judul Baru Pengumuman',
                'body' => 'Isi yang diperbarui.',
                'published_at' => '',
                'image' => $newImage,
            ])
            ->assertRedirect(route('admin.posts.index'))
            ->assertSessionHas('status');

        $post->refresh();
        $this->assertSame('announcement', $post->type);
        $this->assertSame('judul-baru-pengumuman', $post->slug);
        $this->assertNull($post->published_at);
        $this->assertNotSame($oldImage, $post->image_path);
        Storage::disk($disk)->assertMissing($oldImage);
        Storage::disk($disk)->assertExists($post->image_path);
    }

    public function test_editor_can_delete_post_and_its_image(): void
    {
        Storage::fake(config('filesystems.default'));
        $disk = config('filesystems.default');
        $editor = User::factory()->editor()->create();

        $imagePath = UploadedFile::fake()->image('hapus.png')->store('posts', $disk);
        $post = Post::factory()->create(['image_path' => $imagePath]);

        $this->actingAs($editor)
            ->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk($disk)->assertMissing($imagePath);
    }
}
