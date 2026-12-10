<?php

namespace Tests\Feature;

use App\Models\AsesmenWellbeing;
use App\Models\Kategori;
use App\Models\Mood;
use App\Models\PertanyaanAsesmen;
use App\Models\Tugas;
use App\Models\TugasSekolah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DiarifyRevisionTest extends TestCase
{
    use RefreshDatabase;

    protected function seedBasicData(): array
    {
        $guru = User::create([
            'name' => 'Guru Pembimbing',
            'email' => 'guru@diarify.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $siswa = User::create([
            'name' => 'Afifah Siswa',
            'email' => 'afifah@diarify.test',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        $kat = Kategori::create([
            'user_id' => $siswa->id,
            'nama_kategori' => 'Sekolah',
            'warna_label' => '#7A1C1C',
        ]);

        $moodSenang = Mood::create([
            'nama_mood' => 'Senang',
            'emoji' => '😄',
            'valence' => 'positif',
            'arousal' => 'tinggi',
            'warna_badge' => '#16A34A',
        ]);

        $moodCemas = Mood::create([
            'nama_mood' => 'Cemas',
            'emoji' => '😰',
            'valence' => 'negatif',
            'arousal' => 'tinggi',
            'warna_badge' => '#DC2626',
        ]);

        $questions = collect([
            ['WHO5_1', 'WHO-5', 'Vitalitas', 'Saya merasa ceria hari ini', 1],
            ['WHO5_2', 'WHO-5', 'Ketenangan', 'Saya merasa tenang hari ini', 2],
            ['WHO5_3', 'WHO-5', 'Energi', 'Saya merasa aktif hari ini', 3],
            ['WHO5_4', 'WHO-5', 'Istirahat', 'Saya bangun segar hari ini', 4],
            ['WHO5_5', 'WHO-5', 'Makna', 'Hari saya terasa menarik', 5],
            ['SPANE_P1', 'SPANE-P', 'Afek Positif', 'Saya merasa senang atau lega', 6],
            ['SPANE_N1', 'SPANE-N', 'Kecemasan', 'Saya merasa cemas menghadapi tugas', 7],
            ['SPANE_N2', 'SPANE-N', 'Burnout', 'Saya merasa lelah secara mental', 8],
        ])->map(fn ($q) => PertanyaanAsesmen::create([
            'kode_item' => $q[0],
            'instrumen' => $q[1],
            'dimensi' => $q[2],
            'pertanyaan' => $q[3],
            'urutan' => $q[4],
            'is_active' => true,
        ]));

        return compact('guru', 'siswa', 'kat', 'moodSenang', 'moodCemas', 'questions');
    }

    public function test_guru_can_assign_school_task_and_siswa_can_view_and_add_personal_task(): void
    {
        $data = $this->seedBasicData();

        // Guru creates a school task for all students
        $this->actingAs($data['guru'])
            ->post(route('admin.tugas.store'), [
                'judul_tugas' => 'Tugas Matematika Bab 3',
                'mata_pelajaran' => 'Matematika',
                'deskripsi' => 'Kerjakan halaman 45',
                'deadline' => now()->addDays(2)->format('Y-m-d\TH:i'),
                'target_siswa' => 'semua',
                'sub_tugas' => ['Baca materi', 'Kerjakan soal 1-10'],
            ])
            ->assertRedirect(route('admin.tugas.index'));

        $this->assertDatabaseHas('tugas_sekolah', ['judul_tugas' => 'Tugas Matematika Bab 3']);
        $guruTask = Tugas::where('user_id', $data['siswa']->id)->where('sumber_tugas', 'guru')->first();
        $this->assertNotNull($guruTask);
        $this->assertCount(2, $guruTask->subTugas);

        // Siswa cannot delete guru task
        $this->actingAs($data['siswa'])
            ->delete(route('user.tugas.destroy', $guruTask->id))
            ->assertStatus(403);

        // Siswa can toggle guru task status
        $this->actingAs($data['siswa'])
            ->patch(route('user.tugas.toggle', $guruTask->id))
            ->assertRedirect();
        $this->assertEquals('selesai', $guruTask->fresh()->status);

        // Siswa can add & delete personal additional task
        $this->actingAs($data['siswa'])
            ->post(route('user.tugas.store'), [
                'judul_tugas' => 'Latihan Mandiri Coding',
                'kategori_id' => $data['kat']->id,
                'mata_pelajaran' => 'PPLG',
                'deadline' => now()->addDays(1)->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('user.tugas.index'));

        $personalTask = Tugas::where('user_id', $data['siswa']->id)->where('sumber_tugas', 'pribadi')->first();
        $this->assertNotNull($personalTask);

        $this->actingAs($data['siswa'])
            ->delete(route('user.tugas.destroy', $personalTask->id))
            ->assertRedirect();
        $this->assertDatabaseMissing('tugas', ['id' => $personalTask->id]);
    }

    public function test_siswa_can_complete_wellbeing_assessment_with_ai_emotion_detection_and_save_to_journal(): void
    {
        $data = $this->seedBasicData();

        $jawaban = [];
        foreach ($data['questions'] as $q) {
            $jawaban[$q->id] = str_starts_with($q->kode_item, 'SPANE_N') ? 5 : 1;
        }

        $this->actingAs($data['siswa'])
            ->post(route('user.wellbeing.store'), [
                'tanggal' => now()->toDateString(),
                'jawaban' => $jawaban,
                'refleksi_teks' => 'Aku merasa sangat cemas dan overthinking karena deadline tugas ujian mepet.',
            ])
            ->assertRedirect(route('user.wellbeing.index'));

        $asesmen = AsesmenWellbeing::where('user_id', $data['siswa']->id)->first();
        $this->assertNotNull($asesmen);
        $this->assertEquals(20, $asesmen->skor_who5); // 5 items * 1 * 4 = 20
        $this->assertStringContainsString('Cemas', $asesmen->emosi_terdeteksi);
        $this->assertCount($data['questions']->count(), $asesmen->jawaban);

        // Convert assessment to journal
        $this->actingAs($data['siswa'])
            ->post(route('user.wellbeing.jurnal', $asesmen->id))
            ->assertRedirect(route('user.jurnal.index'));

        $this->assertDatabaseHas('jurnal', [
            'user_id' => $data['siswa']->id,
            'asesmen_id' => $asesmen->id,
        ]);
    }

    public function test_live_ai_text_analysis_endpoint_returns_detected_emotion(): void
    {
        $data = $this->seedBasicData();

        $response = $this->actingAs($data['siswa'])
            ->postJson(route('user.wellbeing.analyze'), [
                'isi' => 'Hari ini aku senang sekali dan bangga karena projek sekolah selesai dengan lancar!',
            ]);

        $response->assertOk()
            ->assertJsonStructure([
                'mood_id',
                'mood_nama',
                'emosi_terdeteksi',
                'confidence_ai',
                'analisis_ai',
                'rekomendasi_ai',
            ]);
    }

    public function test_guru_and_siswa_pages_and_seeder_render_without_errors(): void
    {
        $this->seed();

        $guru = User::where('role', 'admin')->firstOrFail();
        $siswa = User::where('email', 'afifah@diarify.test')->firstOrFail();
        $ts = TugasSekolah::firstOrFail();

        $this->actingAs($guru)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($guru)->get(route('admin.tugas.index'))->assertOk();
        $this->actingAs($guru)->get(route('admin.tugas.show', $ts->id))->assertOk();
        $this->actingAs($guru)->get(route('admin.wellbeing.index'))->assertOk();
        $this->actingAs($guru)->get(route('admin.moods.index'))->assertOk();

        $this->actingAs($siswa)->get(route('user.dashboard'))->assertOk();
        $this->actingAs($siswa)->get(route('user.tugas.index', ['sumber' => 'guru']))->assertOk();
        $this->actingAs($siswa)->get(route('user.tugas.index', ['sumber' => 'pribadi']))->assertOk();
        $this->actingAs($siswa)->get(route('user.wellbeing.index'))->assertOk();
        $this->actingAs($siswa)->get(route('user.jurnal.index'))->assertOk();
    }
}
