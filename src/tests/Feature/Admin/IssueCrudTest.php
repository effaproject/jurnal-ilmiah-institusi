<?php

namespace Tests\Feature\Admin;

use App\Models\Issue;
use App\Models\Journal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class IssueCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_issue_management(): void
    {
        $issue = Issue::factory()->create();

        $this->get(route('admin.issues.index'))->assertRedirect(route('login'));
        $this->get(route('admin.issues.create'))->assertRedirect(route('login'));
        $this->post(route('admin.issues.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.issues.edit', $issue))->assertRedirect(route('login'));
        $this->put(route('admin.issues.update', $issue), [])->assertRedirect(route('login'));
        $this->delete(route('admin.issues.destroy', $issue))->assertRedirect(route('login'));
    }

    public function test_editor_can_list_search_filter_and_paginate_issues(): void
    {
        $editor = User::factory()->editor()->create();
        $journalA = Journal::factory()->create(['name' => 'Jurnal Alpha']);
        $journalB = Journal::factory()->create(['name' => 'Jurnal Beta']);

        for ($i = 1; $i <= 10; $i++) {
            Issue::factory()->create([
                'journal_id' => $journalA->id,
                'volume' => 1,
                'number' => $i,
                'is_published' => true,
            ]);
        }

        $draftIssue = Issue::factory()->draft()->create([
            'journal_id' => $journalB->id,
            'title' => 'Edisi Khusus Keamanan Siber',
            'volume' => 2,
            'number' => 1,
        ]);

        $this->actingAs($editor)
            ->get(route('admin.issues.index'))
            ->assertOk()
            ->assertViewHas('issues', fn ($issues) => $issues->count() === 10 && $issues->total() === 11);

        $this->actingAs($editor)
            ->get(route('admin.issues.index', ['q' => 'keamanan siber']))
            ->assertOk()
            ->assertSee($draftIssue->title);

        $this->actingAs($editor)
            ->get(route('admin.issues.index', ['journal_id' => $journalB->id, 'status' => 'draft']))
            ->assertOk()
            ->assertViewHas('issues', fn ($issues) => $issues->total() === 1);
    }

    public function test_editor_can_create_issue_with_cover_and_auto_unique_slug(): void
    {
        Storage::fake(config('filesystems.default'));
        $editor = User::factory()->editor()->create();
        $journal = Journal::factory()->create();

        $cover = UploadedFile::fake()->image('edisi.jpg', 400, 600);

        $this->actingAs($editor)
            ->post(route('admin.issues.store'), [
                'journal_id' => $journal->id,
                'title' => 'Tema Riset Terapan',
                'volume' => 1,
                'number' => 1,
                'year' => 2026,
                'published_date' => '2026-06-15',
                'description' => 'Ringkasan edisi pertama.',
                'pdf_url' => 'https://jurnal.institusi.ac.id/files/vol1-no1.pdf',
                'cover' => $cover,
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.issues.index'))
            ->assertSessionHas('status');

        $first = Issue::query()->where('slug', 'tema-riset-terapan')->firstOrFail();
        $this->assertTrue($first->is_published);
        $this->assertNotNull($first->cover_path);
        Storage::disk(config('filesystems.default'))->assertExists($first->cover_path);

        // Edisi kedua dengan judul sama tetapi nomor berbeda -> slug unik -2
        $this->actingAs($editor)
            ->post(route('admin.issues.store'), [
                'journal_id' => $journal->id,
                'title' => 'Tema Riset Terapan',
                'volume' => 1,
                'number' => 2,
                'year' => 2026,
                'is_published' => '0',
            ])
            ->assertRedirect(route('admin.issues.index'));

        $this->assertDatabaseHas('issues', [
            'slug' => 'tema-riset-terapan-2',
            'is_published' => false,
        ]);
    }

    public function test_issue_validation_rejects_duplicate_and_invalid_data(): void
    {
        $editor = User::factory()->editor()->create();
        $journal = Journal::factory()->create();
        Issue::factory()->create([
            'journal_id' => $journal->id,
            'volume' => 3,
            'number' => 2,
        ]);

        $response = $this->actingAs($editor)
            ->from(route('admin.issues.create'))
            ->post(route('admin.issues.store'), [
                'journal_id' => $journal->id,
                'title' => 'Edisi Ganda',
                'volume' => 3,
                'number' => 2,
                'year' => (int) date('Y') + 2,
                'published_date' => '',
                'pdf_url' => 'bukan-url',
                'is_published' => '1',
            ]);

        $response->assertRedirect(route('admin.issues.create'));
        $response->assertSessionHasErrors([
            'number',
            'year',
            'published_date',
            'pdf_url',
        ]);

        $responseEmpty = $this->actingAs($editor)
            ->post(route('admin.issues.store'), [
                'journal_id' => 99999,
                'title' => '',
                'volume' => 0,
                'number' => 0,
                'year' => 1899,
            ]);

        $responseEmpty->assertSessionHasErrors(['journal_id', 'title', 'volume', 'number', 'year']);
    }

    public function test_editor_can_update_issue_keeping_its_own_volume_and_number(): void
    {
        Storage::fake(config('filesystems.default'));
        $disk = config('filesystems.default');
        $editor = User::factory()->editor()->create();
        $journal = Journal::factory()->create();

        $oldCoverPath = UploadedFile::fake()->image('lama.jpg')->store('issues', $disk);
        $issue = Issue::factory()->create([
            'journal_id' => $journal->id,
            'title' => 'Edisi Lama',
            'slug' => 'edisi-lama',
            'volume' => 2,
            'number' => 1,
            'year' => 2025,
            'cover_path' => $oldCoverPath,
            'is_published' => false,
            'published_date' => null,
        ]);

        $otherIssue = Issue::factory()->create([
            'journal_id' => $journal->id,
            'volume' => 2,
            'number' => 2,
        ]);

        // Gagal jika bentrok dengan edisi lain
        $this->actingAs($editor)
            ->put(route('admin.issues.update', $issue), [
                'journal_id' => $journal->id,
                'title' => 'Bentrok',
                'volume' => $otherIssue->volume,
                'number' => $otherIssue->number,
                'year' => 2025,
            ])
            ->assertSessionHasErrors(['number']);

        // Berhasil jika tetap memakai volume & nomor miliknya sendiri
        $newCover = UploadedFile::fake()->image('baru.png');
        $this->actingAs($editor)
            ->put(route('admin.issues.update', $issue), [
                'journal_id' => $journal->id,
                'title' => 'Edisi Diperbarui',
                'volume' => 2,
                'number' => 1,
                'year' => 2025,
                'published_date' => '2025-08-01',
                'cover' => $newCover,
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.issues.index'))
            ->assertSessionHas('status');

        $issue->refresh();
        $this->assertSame('Edisi Diperbarui', $issue->title);
        $this->assertSame('edisi-diperbarui', $issue->slug);
        $this->assertTrue($issue->is_published);
        Storage::disk($disk)->assertMissing($oldCoverPath);
        Storage::disk($disk)->assertExists($issue->cover_path);
    }

    public function test_editor_can_delete_issue_and_its_cover(): void
    {
        Storage::fake(config('filesystems.default'));
        $disk = config('filesystems.default');
        $editor = User::factory()->editor()->create();

        $coverPath = UploadedFile::fake()->image('hapus.jpg')->store('issues', $disk);
        $issue = Issue::factory()->create(['cover_path' => $coverPath]);

        $this->actingAs($editor)
            ->delete(route('admin.issues.destroy', $issue))
            ->assertRedirect(route('admin.issues.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('issues', ['id' => $issue->id]);
        Storage::disk($disk)->assertMissing($coverPath);
    }
}
