<?php

namespace Tests\Feature\Admin;

use App\Models\Issue;
use App\Models\Journal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JournalCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_journal_management(): void
    {
        $journal = Journal::factory()->create();

        $this->get(route('admin.journals.index'))->assertRedirect(route('login'));
        $this->get(route('admin.journals.create'))->assertRedirect(route('login'));
        $this->post(route('admin.journals.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.journals.edit', $journal))->assertRedirect(route('login'));
        $this->put(route('admin.journals.update', $journal), [])->assertRedirect(route('login'));
        $this->delete(route('admin.journals.destroy', $journal))->assertRedirect(route('login'));
    }

    public function test_editor_can_list_search_and_paginate_journals(): void
    {
        $editor = User::factory()->editor()->create();
        Journal::factory()->count(11)->create();
        $target = Journal::factory()->create([
            'name' => 'Jurnal Khusus Informatika',
            'issn' => '9876-543X',
        ]);

        $this->actingAs($editor)
            ->get(route('admin.journals.index'))
            ->assertOk()
            ->assertViewHas('journals', fn ($journals) => $journals->count() === 10 && $journals->total() === 12);

        $this->actingAs($editor)
            ->get(route('admin.journals.index', ['q' => 'informatika']))
            ->assertOk()
            ->assertSee($target->name);

        $this->actingAs($editor)
            ->get(route('admin.journals.index', ['q' => '9876-543x']))
            ->assertOk()
            ->assertSee($target->name);
    }

    public function test_editor_can_create_journal_with_cover_and_auto_unique_slug(): void
    {
        Storage::fake(config('filesystems.default'));
        $editor = User::factory()->editor()->create();

        $cover = UploadedFile::fake()->image('sampul.jpg', 400, 600);

        $payload = [
            'name' => 'Jurnal Rekayasa Nusantara',
            'issn' => '1234-5678',
            'e_issn' => '1234-567x',
            'description' => 'Deskripsi lengkap jurnal rekayasa.',
            'editor_in_chief' => 'Dr. Andi Pratama',
            'frequency' => '2 kali setahun',
            'website_url' => 'https://jurnal.institusi.ac.id/jrn',
            'cover' => $cover,
            'is_active' => '1',
        ];

        $this->actingAs($editor)
            ->post(route('admin.journals.store'), $payload)
            ->assertRedirect(route('admin.journals.index'))
            ->assertSessionHas('status');

        $first = Journal::query()->where('slug', 'jurnal-rekayasa-nusantara')->firstOrFail();
        $this->assertSame('1234-567X', $first->e_issn);
        $this->assertTrue($first->is_active);
        $this->assertNotNull($first->cover_path);
        Storage::disk(config('filesystems.default'))->assertExists($first->cover_path);

        // Buat jurnal kedua dengan nama sama -> slug otomatis bertambah -2
        unset($payload['cover']);
        $this->actingAs($editor)
            ->post(route('admin.journals.store'), $payload)
            ->assertRedirect(route('admin.journals.index'));

        $this->assertDatabaseHas('journals', [
            'slug' => 'jurnal-rekayasa-nusantara-2',
        ]);
    }

    public function test_journal_validation_rejects_invalid_data(): void
    {
        Storage::fake(config('filesystems.default'));
        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)
            ->from(route('admin.journals.create'))
            ->post(route('admin.journals.store'), [
                'name' => '',
                'issn' => '123-456',
                'e_issn' => 'ABCD-EFGH',
                'description' => '',
                'editor_in_chief' => '',
                'frequency' => '',
                'website_url' => 'bukan-url',
                'cover' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ]);

        $response->assertRedirect(route('admin.journals.create'));
        $response->assertSessionHasErrors([
            'name',
            'issn',
            'e_issn',
            'description',
            'editor_in_chief',
            'frequency',
            'website_url',
            'cover',
        ]);
    }

    public function test_editor_can_update_journal_and_replace_cover(): void
    {
        Storage::fake(config('filesystems.default'));
        $disk = config('filesystems.default');
        $editor = User::factory()->editor()->create();

        $oldCoverPath = UploadedFile::fake()->image('lama.jpg')->store('journals', $disk);
        $journal = Journal::factory()->create([
            'name' => 'Jurnal Lama',
            'slug' => 'jurnal-lama',
            'cover_path' => $oldCoverPath,
            'is_active' => true,
        ]);

        $newCover = UploadedFile::fake()->image('baru.webp', 400, 600);

        $this->actingAs($editor)
            ->put(route('admin.journals.update', $journal), [
                'name' => 'Jurnal Baru',
                'issn' => '2345-6789',
                'e_issn' => '',
                'description' => 'Deskripsi terbaru.',
                'editor_in_chief' => 'Dr. Nina Sari',
                'frequency' => '3 kali setahun',
                'website_url' => '',
                'cover' => $newCover,
            ])
            ->assertRedirect(route('admin.journals.index'))
            ->assertSessionHas('status');

        $journal->refresh();
        $this->assertSame('Jurnal Baru', $journal->name);
        $this->assertSame('jurnal-baru', $journal->slug);
        $this->assertFalse($journal->is_active);
        $this->assertNotSame($oldCoverPath, $journal->cover_path);
        Storage::disk($disk)->assertMissing($oldCoverPath);
        Storage::disk($disk)->assertExists($journal->cover_path);
    }

    public function test_journal_with_issues_cannot_be_deleted(): void
    {
        $editor = User::factory()->editor()->create();
        $journal = Journal::factory()->create(['name' => 'Jurnal Berisi Edisi']);
        Issue::factory()->create(['journal_id' => $journal->id]);

        $response = $this->actingAs($editor)
            ->delete(route('admin.journals.destroy', $journal));

        $response->assertRedirect(route('admin.journals.index'));
        $response->assertSessionHas('error');
        $this->assertStringContainsString(
            'tidak dapat dihapus karena masih memiliki 1 edisi',
            session('error'),
        );
        $this->assertDatabaseHas('journals', ['id' => $journal->id]);
    }

    public function test_journal_without_issues_can_be_deleted_with_cover(): void
    {
        Storage::fake(config('filesystems.default'));
        $disk = config('filesystems.default');
        $editor = User::factory()->editor()->create();

        $coverPath = UploadedFile::fake()->image('hapus.png')->store('journals', $disk);
        $journal = Journal::factory()->create(['cover_path' => $coverPath]);

        $this->actingAs($editor)
            ->delete(route('admin.journals.destroy', $journal))
            ->assertRedirect(route('admin.journals.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('journals', ['id' => $journal->id]);
        Storage::disk($disk)->assertMissing($coverPath);
    }
}
