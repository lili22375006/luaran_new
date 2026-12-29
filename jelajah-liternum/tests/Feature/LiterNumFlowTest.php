<?php

namespace Tests\Feature;

use App\Models\GameScore;
use App\Models\Material;
use App\Models\Question;
use App\Models\Teacher;
use Database\Seeders\LiterNumSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LiterNumFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(LiterNumSeeder::class);
    }

    public function test_seeder_populates_45_questions_and_9_materials(): void
    {
        $this->assertSame(45, Question::count());
        $this->assertSame(9, Material::count());
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/menu')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Jelajah LiterNum');
    }

    public function test_full_teacher_flow_from_login_to_unlocking_level(): void
    {
        // 1. Login
        $res = $this->post('/login', [
            'name' => 'Lili Mahdaniati',
            'school' => 'SMA Muhammadiyah Kendari',
        ]);
        $res->assertRedirect('/menu');

        $teacher = Teacher::first();
        $this->assertNotNull($teacher);

        // 2. All main pages render 200 OK
        $this->get('/menu')->assertOk()->assertSee('Halo, Lili Mahdaniati!');
        $this->get('/materi')->assertOk()->assertSee('Materi Literasi');
        $this->get('/skor')->assertOk()->assertSee('Skor');
        $this->get('/bank-soal')->assertOk()->assertSee('Bank Soal');
        $this->get('/misi')->assertOk()->assertSee('Misi Gabungan');
        $this->get('/panduan')->assertOk()->assertSee('Lili Mahdaniati');

        // 3. Locked level 2 redirects back to menu
        $this->get('/game/matematika/2')->assertRedirect('/menu');

        // 4. Play level 1 renders quiz
        $this->get('/game/matematika/1')->assertOk()->assertSee('Balap Angka');
        $this->get('/game/bahasa/1')->assertOk()->assertSee('Ular Tangga Teks');
        $this->get('/game/inggris/1')->assertOk()->assertSee('Harta Karun Kata');
        $this->get('/game/mixed')->assertOk()->assertSee('Misi Gabungan');

        // 5. Finish level 1 with 1/3 (33%) -> should NOT unlock level 2
        $failPayload = [
            'is_mixed' => false,
            'subject' => 'bahasa',
            'level' => 1,
            'points' => 20,
            'best_combo' => 1,
            'duration_sec' => 18,
            'answers' => [
                ['question' => 'Q1', 'options' => ['A', 'B', 'C', 'D'], 'selectedIndex' => 0, 'correctIndex' => 0, 'steps' => ['S1'], 'isCorrect' => true],
                ['question' => 'Q2', 'options' => ['A', 'B', 'C', 'D'], 'selectedIndex' => 1, 'correctIndex' => 0, 'steps' => ['S1'], 'isCorrect' => false],
                ['question' => 'Q3', 'options' => ['A', 'B', 'C', 'D'], 'selectedIndex' => 1, 'correctIndex' => 0, 'steps' => ['S1'], 'isCorrect' => false],
            ],
        ];
        $this->postJson('/game/finish', $failPayload)->assertOk();
        $this->assertSame(1, $teacher->fresh()->unlockedLevel('bahasa'));

        // 6. Finish level 1 with 3/3 (100%) -> unlocks level 2
        $passPayload = [
            'is_mixed' => false,
            'subject' => 'matematika',
            'level' => 1,
            'points' => 110,
            'best_combo' => 3,
            'duration_sec' => 20,
            'answers' => [
                ['question' => 'Q1', 'options' => ['A', 'B', 'C', 'D'], 'selectedIndex' => 0, 'correctIndex' => 0, 'steps' => ['S1'], 'isCorrect' => true],
                ['question' => 'Q2', 'options' => ['A', 'B', 'C', 'D'], 'selectedIndex' => 0, 'correctIndex' => 0, 'steps' => ['S1'], 'isCorrect' => true],
                ['question' => 'Q3', 'options' => ['A', 'B', 'C', 'D'], 'selectedIndex' => 0, 'correctIndex' => 0, 'steps' => ['S1'], 'isCorrect' => true],
            ],
        ];
        $json = $this->postJson('/game/finish', $passPayload)->assertOk()->json();
        $this->assertSame(2, $teacher->fresh()->unlockedLevel('matematika'));
        $this->get($json['redirect_url'])->assertOk()->assertSee('LULUS LEVEL');
        $this->get('/game/matematika/2')->assertOk();

        // 7. Toggle material read
        $mat = Material::first();
        $this->post("/materi/{$mat->id}/toggle-read")->assertRedirect();
        $this->assertSame(1, $teacher->readMaterials()->count());

        // 8. Claim mission m-first
        $this->post('/misi/m-first/claim')->assertRedirect();
        $this->assertSame(50, $teacher->fresh()->bonus_points);

        // 9. Bank Soal CRUD
        $this->post('/bank-soal', [
            'subject' => 'matematika',
            'level' => 1,
            'topic' => 'Test',
            'question' => 'Berapa 2 + 2?',
            'option_0' => '3',
            'option_1' => '4',
            'option_2' => '5',
            'option_3' => '6',
            'correct_index' => 1,
            'steps_text' => "Hitung 2 + 2\nHasilnya 4",
        ])->assertRedirect('/bank-soal');
        $this->assertSame(46, Question::count());

        $custom = Question::where('is_custom', true)->first();
        $this->delete("/bank-soal/{$custom->id}")->assertRedirect('/bank-soal');
        $this->assertSame(45, Question::count());

        // 10. Export CSV works
        $this->get('/skor/export')->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');

        // 11. Mode toggle 3 -> 5
        $this->post('/menu/mode', ['questions_per_level' => 5])->assertRedirect('/menu');
        $this->assertSame(5, $teacher->fresh()->questions_per_level);

        // 12. Logout
        $this->post('/logout')->assertRedirect('/login');
        $this->assertCount(2, GameScore::all());
    }
}
