<?php

namespace Tests\Feature;

use App\Models\Materi;
use App\Models\User;
use Database\Seeders\MateriSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MateriWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $guru;
    protected User $murid;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            UserSeeder::class,
            MateriSeeder::class,
        ]);

        $this->guru = User::where('role', 'guru')->first();
        $this->murid = User::where('role', 'murid')->first();
    }

    public function test_login_page_renders_successfully()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Masuk ke ChemEdu');
        $response->assertSee('guru_demo');
    }

    public function test_guru_can_see_materi_management_page()
    {
        $response = $this->actingAs($this->guru)->get('/guru/materi');
        $response->assertStatus(200);
        $response->assertSee('Publikasi Materi');
    }

    public function test_murid_cannot_access_guru_materi_management()
    {
        $response = $this->actingAs($this->murid)->get('/guru/materi');
        $response->assertStatus(403);
    }

    public function test_guru_can_create_new_materi_with_pdf_and_video()
    {
        Storage::fake('public');

        $pdfFile = UploadedFile::fake()->create('buku_kimia_dasar.pdf', 2048, 'application/pdf');

        $data = [
            'judul' => 'Termokimia & Entalpi Reaksi Lengkap',
            'kelas' => '11',
            'deskripsi' => 'Pengantar hukum Hess dan reaksi eksoterm endoterm',
            'icon' => '🔥',
            'video_url' => 'https://www.youtube.com/watch?v=ABJjRldplC4',
            'pdf_file' => $pdfFile,
            'sub_text' => "Hukum Kekekalan Energi\nReaksi Eksoterm & Endoterm\nPerhitungan Entalpi",
            'is_published' => '1',
            'sections' => [
                [
                    'icon' => '🔥',
                    'judul' => '1. Konsep Sistem & Lingkungan',
                    'isi' => 'Sistem adalah bagian dari alam semesta yang menjadi pusat perhatian...'
                ]
            ]
        ];

        $response = $this->actingAs($this->guru)->post('/guru/materi', $data);
        $response->assertRedirect('/guru/materi');

        $materi = Materi::where('judul', 'Termokimia & Entalpi Reaksi Lengkap')->first();
        $this->assertNotNull($materi);
        $this->assertNotNull($materi->pdf_file);
        $this->assertEquals('https://www.youtube.com/watch?v=ABJjRldplC4', $materi->video_url);
        $this->assertEquals('ABJjRldplC4', $materi->youtube_id);

        Storage::disk('public')->assertExists($materi->pdf_file);

        // Student visits reader view
        $studentResponse = $this->actingAs($this->murid)->get('/materi/' . $materi->slug);
        $studentResponse->assertStatus(200);
        $studentResponse->assertSee('Buku Digital Interaktif');
        $studentResponse->assertSee('Unduh PDF');
        $studentResponse->assertSee('Video Pembelajaran Interaktif');
    }

    public function test_guru_can_edit_existing_materi()
    {
        $materi = Materi::first();

        $updateData = [
            'judul' => 'Judul Materi yang Diperbarui Spesial',
            'kelas' => '12',
            'deskripsi' => 'Deskripsi baru setelah diedit guru',
            'icon' => '⚛️',
            'sub_text' => "Sub Topik Baru 1\nSub Topik Baru 2",
            'is_published' => '1',
            'sections' => [
                [
                    'icon' => '⚛️',
                    'judul' => '1. Bab Baru Revisi',
                    'isi' => 'Konten revisi oleh guru...'
                ]
            ]
        ];

        $response = $this->actingAs($this->guru)->put('/guru/materi/' . $materi->id, $updateData);
        $response->assertRedirect('/guru/materi');

        $materi->refresh();
        $this->assertEquals('Judul Materi yang Diperbarui Spesial', $materi->judul);
        $this->assertEquals('12', $materi->kelas);
    }

    public function test_guru_can_toggle_publish_status()
    {
        $materi = Materi::create([
            'guru_id' => $this->guru->id,
            'slug' => 'materi-draft-rahasia',
            'judul' => 'Materi Draft Rahasia Guru',
            'kelas' => '10',
            'deskripsi' => 'Materi ini sedang dirancang',
            'is_published' => true,
        ]);

        // Toggle to unpublish
        $response = $this->actingAs($this->guru)->post('/guru/materi/' . $materi->id . '/toggle');
        $response->assertRedirect('/guru/materi');

        $materi->refresh();
        $this->assertFalse((bool)$materi->is_published);

        // Murid should NOT see the draft in the materi list
        $studentResponse = $this->actingAs($this->murid)->get('/materi');
        $studentResponse->assertDontSee('Materi Draft Rahasia Guru');
    }

    public function test_student_sees_materi_list_and_views_interactive_video_inside_materi_page()
    {
        // 1. In main list, student sees materials with badges
        $response = $this->actingAs($this->murid)->get('/materi');
        $response->assertStatus(200);
        $response->assertSee('Kurikulum & Materi Kimia SMA', false);
        $response->assertSee('Video Interaktif');

        // 2. Student clicks into a specific material (e.g. teori-atom)
        $materi = Materi::where('slug', 'teori-atom')->first();
        $detailResponse = $this->actingAs($this->murid)->get('/materi/' . $materi->slug);
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Video Pembelajaran Interaktif');
        $detailResponse->assertSee($materi->youtube_embed_url);
    }
}
