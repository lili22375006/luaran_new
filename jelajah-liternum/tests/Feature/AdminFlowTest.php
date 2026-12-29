<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\GameScore;
use App\Models\Material;
use App\Models\Question;
use App\Models\Teacher;
use Database\Seeders\AdminSeeder;
use Database\Seeders\LiterNumSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(LiterNumSeeder::class);
        $this->seed(AdminSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/guru')->assertRedirect('/admin/login');
        $this->get('/admin/soal')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('Panel Admin');
    }

    public function test_admin_can_login_and_access_all_modules(): void
    {
        // Invalid credentials rejected
        $this->post('/admin/login', [
            'email' => 'admin@liternum.id',
            'password' => 'wrongpassword',
        ])->assertSessionHasErrors('email');

        // Valid login
        $this->post('/admin/login', [
            'email' => 'admin@liternum.id',
            'password' => 'admin12345',
        ])->assertRedirect('/admin');

        // Seed sample teacher & score
        $teacher = Teacher::create([
            'name' => 'Siti Aminah',
            'school' => 'SMA Muhammadiyah Kendari',
            'bonus_points' => 50,
            'questions_per_level' => 3,
            'last_login_at' => now(),
        ]);

        $score = GameScore::create([
            'teacher_id' => $teacher->id,
            'subject' => 'matematika',
            'level' => 1,
            'is_mixed' => false,
            'correct_count' => 3,
            'wrong_count' => 0,
            'total_questions' => 3,
            'percentage' => 100,
            'points' => 110,
            'best_combo' => 3,
            'duration_sec' => 18,
            'passed' => true,
            'answers' => [
                ['question' => 'Q1', 'options' => ['A', 'B', 'C', 'D'], 'selectedIndex' => 0, 'correctIndex' => 0, 'steps' => ['Step 1'], 'isCorrect' => true],
            ],
        ]);

        // All admin pages render 200 OK
        $this->get('/admin')->assertOk()->assertSee('Dashboard Admin');
        $this->get('/admin/guru')->assertOk()->assertSee('Siti Aminah');
        $this->get("/admin/guru/{$teacher->id}")->assertOk()->assertSee('Progres Level');
        $this->get('/admin/soal')->assertOk()->assertSee('Kelola Bank Soal');
        $this->get('/admin/materi')->assertOk()->assertSee('Kelola Materi');
        $this->get('/admin/skor')->assertOk()->assertSee('Rekap Skor');
        $this->get("/admin/skor/{$score->id}")->assertOk()->assertSee('Rincian Jawaban');
        $this->get('/admin/misi')->assertOk()->assertSee('Monitoring Misi');
        $this->get('/admin/pengaturan')->assertOk()->assertSee('Aturan Permainan');

        // Teacher CRUD
        $this->post('/admin/guru', [
            'name' => 'Ahmad Fauzi',
            'school' => 'SMA Muhammadiyah Bau-Bau',
            'bonus_points' => 25,
        ])->assertRedirect('/admin/guru');
        $ahmad = Teacher::where('name', 'Ahmad Fauzi')->first();
        $this->assertNotNull($ahmad);

        $this->put("/admin/guru/{$ahmad->id}", [
            'name' => 'Ahmad Fauzi, S.Pd.',
            'school' => 'SMA Muhammadiyah Bau-Bau',
            'bonus_points' => 40,
            'questions_per_level' => 5,
        ])->assertRedirect();
        $this->assertSame(40, $ahmad->fresh()->bonus_points);

        $this->delete("/admin/guru/{$ahmad->id}")->assertRedirect('/admin/guru');
        $this->assertNull(Teacher::find($ahmad->id));

        // Question CRUD + CSV export
        $this->post('/admin/soal', [
            'subject' => 'matematika',
            'level' => 1,
            'topic' => 'Penjumlahan',
            'question' => 'Berapa 10 + 15?',
            'option_0' => '20',
            'option_1' => '25',
            'option_2' => '30',
            'option_3' => '35',
            'correct_index' => 1,
            'steps_text' => "Jumlahkan 10 dan 15.\nHasilnya 25.",
        ])->assertRedirect('/admin/soal');
        $q = Question::where('is_custom', true)->first();
        $this->assertNotNull($q);

        $this->get('/admin/soal/export')->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->delete("/admin/soal/{$q->id}")->assertRedirect('/admin/soal');

        // Material CRUD
        $this->post('/admin/materi', [
            'subject' => 'inggris',
            'level' => 2,
            'title' => 'Skimming & Scanning',
            'summary' => 'Teknik membaca cepat bahasa Inggris.',
            'points_text' => "Skimming mencari ide pokok.\nScanning mencari informasi spesifik.",
            'example' => 'Find the date in the notice quickly.',
        ])->assertRedirect('/admin/materi');
        $mat = Material::where('title', 'Skimming & Scanning')->first();
        $this->assertNotNull($mat);
        $this->delete("/admin/materi/{$mat->id}")->assertRedirect('/admin/materi');

        // Score CSV export
        $this->get('/admin/skor/export')->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');

        // Settings update
        $this->put('/admin/pengaturan/game', [
            'pass_threshold' => 75,
            'points_per_correct' => 25,
            'combo_bonus' => 15,
            'speed_bonus' => 12,
            'speed_limit_sec' => 8,
        ])->assertRedirect();
        $this->assertSame(75, AppSetting::getInt('pass_threshold', 70));
        $this->assertSame(25, AppSetting::getInt('points_per_correct', 20));

        // Logout admin
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->get('/admin')->assertRedirect('/admin/login');
    }
}
