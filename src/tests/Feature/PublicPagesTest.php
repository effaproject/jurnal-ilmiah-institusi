<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Issue;
use App\Models\Journal;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_only_active_journals_and_published_content(): void
    {
        SiteSetting::setValue('site_name', 'Portal Uji Institusi');
        SiteSetting::setValue('hero_title', 'Judul Hero Uji');

        $activeJournal = Journal::factory()->create(['name' => 'Jurnal Aktif Utama', 'is_active' => true]);
        $inactiveJournal = Journal::factory()->inactive()->create(['name' => 'Jurnal Nonaktif Tersembunyi']);

        $publishedIssue = Issue::factory()->published()->create([
            'journal_id' => $activeJournal->id,
            'title' => 'Edisi Terbit Aktif',
        ]);
        $draftIssue = Issue::factory()->draft()->create([
            'journal_id' => $activeJournal->id,
            'title' => 'Edisi Draf Tersembunyi',
        ]);
        $inactiveJournalIssue = Issue::factory()->published()->create([
            'journal_id' => $inactiveJournal->id,
            'title' => 'Edisi Dari Jurnal Nonaktif',
        ]);

        Post::factory()->news()->create(['title' => 'Berita Terbit Satu']);
        Post::factory()->news()->draft()->create(['title' => 'Berita Draf Rahasia']);
        Post::factory()->announcement()->create(['title' => 'Pengumuman Terbit Satu']);
        Post::factory()->announcement()->draft()->create(['title' => 'Pengumuman Draf Rahasia']);

        StudyProgram::factory()->create(['name' => 'Teknik Informatika']);
        Facility::factory()->create(['name' => 'Perpustakaan Digital']);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Portal Uji Institusi');
        $response->assertSee('Judul Hero Uji');
        $response->assertSee($activeJournal->name);
        $response->assertDontSee($inactiveJournal->name);
        $response->assertSee($publishedIssue->title);
        $response->assertDontSee($draftIssue->title);
        $response->assertDontSee($inactiveJournalIssue->title);
        $response->assertSee('Berita Terbit Satu');
        $response->assertDontSee('Berita Draf Rahasia');
        $response->assertSee('Pengumuman Terbit Satu');
        $response->assertDontSee('Pengumuman Draf Rahasia');
        $response->assertSee('Teknik Informatika');
        $response->assertSee('Perpustakaan Digital');
        $response->assertSee(route('login'));
    }

    public function test_authenticated_user_sees_dashboard_link_pointing_to_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('admin.dashboard'));
    }

    public function test_journal_catalog_hides_inactive_journals_and_supports_search(): void
    {
        $matching = Journal::factory()->create([
            'name' => 'Jurnal Komputasi Cerdas',
            'issn' => '2541-998X',
            'is_active' => true,
        ]);
        $other = Journal::factory()->create([
            'name' => 'Jurnal Ekonomi Terapan',
            'issn' => '2600-1111',
            'is_active' => true,
        ]);
        $inactive = Journal::factory()->inactive()->create([
            'name' => 'Jurnal Komputasi Lama',
            'issn' => '2541-0000',
        ]);

        $this->get(route('journals.index'))
            ->assertOk()
            ->assertSee($matching->name)
            ->assertSee($other->name)
            ->assertDontSee($inactive->name);

        $this->get(route('journals.index', ['q' => 'komputasi']))
            ->assertOk()
            ->assertSee($matching->name)
            ->assertDontSee($other->name)
            ->assertDontSee($inactive->name);

        $this->get(route('journals.index', ['q' => '2541-998x']))
            ->assertOk()
            ->assertSee($matching->name)
            ->assertDontSee($other->name);
    }

    public function test_journal_detail_shows_only_published_issues_and_filters_by_year(): void
    {
        $journal = Journal::factory()->create(['is_active' => true]);
        $issue2026 = Issue::factory()->published()->create([
            'journal_id' => $journal->id,
            'title' => 'Edisi Tahun 2026',
            'volume' => 2,
            'number' => 1,
            'year' => 2026,
        ]);
        $issue2024 = Issue::factory()->published()->create([
            'journal_id' => $journal->id,
            'title' => 'Edisi Tahun 2024',
            'volume' => 1,
            'number' => 1,
            'year' => 2024,
        ]);
        $draft = Issue::factory()->draft()->create([
            'journal_id' => $journal->id,
            'title' => 'Edisi Draf 2026',
            'volume' => 2,
            'number' => 2,
            'year' => 2026,
        ]);

        $this->get(route('journals.show', $journal->slug))
            ->assertOk()
            ->assertSee($journal->name)
            ->assertSee($issue2026->title)
            ->assertSee($issue2024->title)
            ->assertDontSee($draft->title);

        $this->get(route('journals.show', ['slug' => $journal->slug, 'year' => 2026]))
            ->assertOk()
            ->assertSee($issue2026->title)
            ->assertDontSee($issue2024->title)
            ->assertDontSee($draft->title);
    }

    public function test_inactive_journal_detail_returns_404(): void
    {
        $inactive = Journal::factory()->inactive()->create();

        $this->get(route('journals.show', $inactive->slug))->assertNotFound();
    }

    public function test_published_issue_detail_page_is_accessible(): void
    {
        $journal = Journal::factory()->create(['is_active' => true]);
        $issue = Issue::factory()->published()->create([
            'journal_id' => $journal->id,
            'title' => 'Edisi Lengkap Publik',
            'volume' => 5,
            'number' => 2,
            'year' => 2026,
            'pdf_url' => 'https://jurnal.institusi.ac.id/files/vol5-no2.pdf',
        ]);

        $this->get(route('issues.show', $issue->slug))
            ->assertOk()
            ->assertSee($issue->title)
            ->assertSee($journal->name)
            ->assertSee('Vol. 5')
            ->assertSee('No. 2')
            ->assertSee('2026')
            ->assertSee('https://jurnal.institusi.ac.id/files/vol5-no2.pdf')
            ->assertSee('Buka PDF');
    }

    public function test_draft_issue_and_issue_from_inactive_journal_return_404(): void
    {
        $activeJournal = Journal::factory()->create(['is_active' => true]);
        $draftIssue = Issue::factory()->draft()->create([
            'journal_id' => $activeJournal->id,
        ]);

        $inactiveJournal = Journal::factory()->inactive()->create();
        $hiddenIssue = Issue::factory()->published()->create([
            'journal_id' => $inactiveJournal->id,
        ]);

        $this->get(route('issues.show', $draftIssue->slug))->assertNotFound();
        $this->get(route('issues.show', $hiddenIssue->slug))->assertNotFound();
    }

    public function test_profile_page_displays_welcome_vision_and_mission(): void
    {
        SiteSetting::setValue('welcome_message', 'Sambutan resmi pimpinan institusi.');
        SiteSetting::setValue('vision', 'Visi publikasi terpercaya.');
        SiteSetting::setValue('mission', "Misi pertama.\nMisi kedua.");

        $this->get(route('profile'))
            ->assertOk()
            ->assertSee('Sambutan resmi pimpinan institusi.')
            ->assertSee('Visi publikasi terpercaya.')
            ->assertSee('Misi pertama.')
            ->assertSee('Misi kedua.');
    }

    public function test_posts_index_filters_by_type_hides_drafts_and_paginates(): void
    {
        Post::factory()->news()->count(10)->create();
        $announcement = Post::factory()->announcement()->create(['title' => 'Pengumuman Resmi Uji']);
        $draft = Post::factory()->news()->draft()->create(['title' => 'Berita Draf Tersembunyi']);

        // Halaman default: hanya yang terbit (11 total), paginasi 9 per halaman
        $this->get(route('posts.index'))
            ->assertOk()
            ->assertDontSee($draft->title)
            ->assertViewHas('posts', fn ($posts) => $posts->count() === 9 && $posts->total() === 11);

        // Filter berita
        $this->get(route('posts.index', ['type' => 'news']))
            ->assertOk()
            ->assertDontSee($announcement->title)
            ->assertDontSee($draft->title)
            ->assertViewHas('posts', fn ($posts) => $posts->total() === 10);

        // Filter pengumuman
        $this->get(route('posts.index', ['type' => 'announcement']))
            ->assertOk()
            ->assertSee($announcement->title)
            ->assertViewHas('posts', fn ($posts) => $posts->total() === 1);
    }

    public function test_post_detail_shows_published_and_returns_404_for_draft(): void
    {
        $published = Post::factory()->news()->create([
            'title' => 'Berita Terbit Lengkap',
            'body' => 'Isi berita lengkap untuk pembaca publik.',
        ]);
        $draft = Post::factory()->news()->draft()->create([
            'title' => 'Berita Draf Tidak Boleh Muncul',
        ]);

        $this->get(route('posts.show', $published->slug))
            ->assertOk()
            ->assertSee($published->title)
            ->assertSee('Isi berita lengkap untuk pembaca publik.');

        $this->get(route('posts.show', $draft->slug))->assertNotFound();
    }

    public function test_post_detail_uses_indonesian_date_and_index_pagination_uses_indonesian_text(): void
    {
        $post = Post::factory()->news()->create([
            'title' => 'Berita Tanggal Lokal',
            'published_at' => Carbon::create(2026, 12, 18, 9, 0),
        ]);

        $this->get(route('posts.show', $post->slug))
            ->assertOk()
            ->assertSee('18 Desember 2026');

        Post::factory()->news()->count(10)->create();

        $this->get(route('posts.index'))
            ->assertOk()
            ->assertSee('Menampilkan')
            ->assertSee('Sebelumnya');
    }

    public function test_study_programs_and_facilities_pages_display_database_records(): void
    {
        StudyProgram::factory()->create([
            'name' => 'Rekayasa Perangkat Lunak',
            'level' => 'D4',
            'description' => 'Fokus pada pengembangan perangkat lunak.',
        ]);
        Facility::factory()->create([
            'name' => 'Laboratorium Jaringan',
            'description' => 'Sarana praktikum jaringan komputer.',
        ]);

        $this->get(route('study-programs.index'))
            ->assertOk()
            ->assertSee('Rekayasa Perangkat Lunak')
            ->assertSee('D4')
            ->assertSee('Fokus pada pengembangan perangkat lunak.');

        $this->get(route('facilities.index'))
            ->assertOk()
            ->assertSee('Laboratorium Jaringan')
            ->assertSee('Sarana praktikum jaringan komputer.');
    }
}
