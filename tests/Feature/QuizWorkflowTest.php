<?php

namespace Tests\Feature;

use App\Models\QuizPaket;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected $guru;
    protected $murid;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->guru = User::where('role', 'guru')->first();
        $this->murid = User::where('role', 'murid')->first();
    }

    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_student_can_view_published_quizzes(): void
    {
        $response = $this->actingAs($this->murid)->get('/quiz');
        $response->assertStatus(200);
        $response->assertSee('Pilih Paket Quiz');
    }

    public function test_student_can_access_and_submit_quiz(): void
    {
        $paket = QuizPaket::where('is_published', true)->first();
        $this->assertNotNull($paket);

        $response = $this->actingAs($this->murid)->get("/quiz/{$paket->id}");
        $response->assertStatus(200);

        // Submit quiz
        $submitData = [
            'jawaban' => [
                0 => 1,
                1 => 3,
                2 => 0,
            ]
        ];

        $submitRes = $this->actingAs($this->murid)->postJson("/quiz/{$paket->id}/submit", $submitData);
        $submitRes->assertStatus(200);
        $submitRes->assertJsonStructure(['skor', 'benar', 'total', 'grade', 'detail']);
    }

    public function test_guru_can_view_quiz_management_dashboard(): void
    {
        $response = $this->actingAs($this->guru)->get('/guru/quiz');
        $response->assertStatus(200);
        $response->assertSee('Kelola Paket Quiz');
    }

    public function test_guru_can_create_and_publish_quiz(): void
    {
        $createRes = $this->actingAs($this->guru)->get('/guru/quiz/create');
        $createRes->assertStatus(200);

        $payload = [
            'judul' => 'Quiz Termokimia Eksperimen',
            'deskripsi' => 'Pengujian entalpi reaksi dan kalorimeter',
            'tipe' => 'ulangan',
            'kelas' => 'XI',
            'durasi_menit' => 25,
            'soals' => [
                [
                    'pertanyaan' => 'Reaksi yang membebaskan kalor ke lingkungan disebut...',
                    'opsi' => ['Endoterm', 'Eksoterm', 'Isoterm', 'Adiabatis'],
                    'jawaban_benar' => 1,
                    'penjelasan' => 'Reaksi eksoterm melepaskan kalor (ΔH bernilai negatif).'
                ],
                [
                    'pertanyaan' => 'Satuan standar entalpi reaksi (ΔH) adalah...',
                    'opsi' => ['kJ/mol', 'Kalori', 'Joule/detik', 'Watt'],
                    'jawaban_benar' => 0,
                    'penjelasan' => 'Satuan SI entalpi reaksi adalah kJ/mol.'
                ]
            ]
        ];

        $postRes = $this->actingAs($this->guru)->post('/guru/quiz', $payload);
        $postRes->assertRedirect(route('guru.quiz.index'));

        $created = QuizPaket::where('judul', 'Quiz Termokimia Eksperimen')->first();
        $this->assertNotNull($created);
        $this->assertEquals(2, $created->soals()->count());

        // Toggle publish
        $toggleRes = $this->actingAs($this->guru)->post("/guru/quiz/{$created->id}/toggle");
        $toggleRes->assertRedirect(route('guru.quiz.index'));
        $created->refresh();
        $this->assertTrue((bool)$created->is_published);
    }

    public function test_guru_can_view_nilai_rekap(): void
    {
        $response = $this->actingAs($this->guru)->get('/nilai');
        $response->assertStatus(200);
        $response->assertSee('Rekap Nilai');
    }
}
