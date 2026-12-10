<?php

namespace Tests\Unit;

use App\Services\StudySchedulerService;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class StudySchedulerServiceTest extends TestCase
{
    private StudySchedulerService $scheduler;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-01-05 09:00:00');
        $this->scheduler = new StudySchedulerService;
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    /**
     * @param  array<int, array<string, mixed>>  $days
     * @return array<string, int>
     */
    private function minutesPerCourse(array $days): array
    {
        $minutes = [];

        foreach ($days as $day) {
            foreach ($day['items'] as $item) {
                $minutes[$item['name']] = ($minutes[$item['name']] ?? 0) + $item['minutes'];
            }
        }

        return $minutes;
    }

    public function test_total_jam_harian_selalu_sesuai_jam_belajar_per_hari(): void
    {
        $result = $this->scheduler->schedule([
            ['name' => 'Kalkulus', 'exam_date' => '2026-01-10', 'difficulty' => 5],
            ['name' => 'Basis Data', 'exam_date' => '2026-01-12', 'difficulty' => 3],
            ['name' => 'Jaringan', 'exam_date' => '2026-01-15', 'difficulty' => 2],
        ], '2026-01-05', 4);

        $this->assertNotEmpty($result['days']);

        foreach ($result['days'] as $day) {
            $this->assertSame(240, $day['total_minutes'], "Total harian {$day['date']} harus 240 menit.");
            $this->assertSame(240, array_sum(array_column($day['items'], 'minutes')));
        }

        $this->assertSame(240, $result['daily_minutes']);
    }

    public function test_mata_kuliah_lebih_sulit_mendapat_porsi_lebih_besar(): void
    {
        $result = $this->scheduler->schedule([
            ['name' => 'Sulit', 'exam_date' => '2026-01-10', 'difficulty' => 5],
            ['name' => 'Mudah', 'exam_date' => '2026-01-10', 'difficulty' => 1],
        ], '2026-01-05', 3);

        $minutes = $this->minutesPerCourse($result['days']);

        $this->assertGreaterThan($minutes['Mudah'], $minutes['Sulit']);
    }

    public function test_ujian_lebih_dekat_mendapat_porsi_lebih_besar(): void
    {
        $result = $this->scheduler->schedule([
            ['name' => 'Dekat', 'exam_date' => '2026-01-06', 'difficulty' => 3],
            ['name' => 'Jauh', 'exam_date' => '2026-01-20', 'difficulty' => 3],
        ], '2026-01-05', 4);

        $firstDay = $result['days'][0];
        $minutes = [];

        foreach ($firstDay['items'] as $item) {
            $minutes[$item['name']] = $item['minutes'];
        }

        $this->assertGreaterThan($minutes['Jauh'], $minutes['Dekat']);
    }

    public function test_tidak_ada_jadwal_pada_atau_setelah_tanggal_ujian(): void
    {
        $result = $this->scheduler->schedule([
            ['name' => 'Algoritma', 'exam_date' => '2026-01-08', 'difficulty' => 4],
            ['name' => 'Sistem Operasi', 'exam_date' => '2026-01-10', 'difficulty' => 3],
        ], '2026-01-05', 4);

        foreach ($result['days'] as $day) {
            $this->assertLessThan('2026-01-10', $day['date']);

            foreach ($day['items'] as $item) {
                $this->assertLessThan($item['exam_date'], $day['date'], 'Mata kuliah tidak boleh dijadwalkan pada hari ujiannya.');
            }
        }

        $this->assertSame('2026-01-09', end($result['days'])['date']);
        $this->assertNotContains('2026-01-10', array_column($result['days'], 'date'));
    }

    public function test_semua_durasi_merupakan_kelipatan_lima_belas_menit(): void
    {
        $result = $this->scheduler->schedule([
            ['name' => 'A', 'exam_date' => '2026-01-09', 'difficulty' => 1],
            ['name' => 'B', 'exam_date' => '2026-01-11', 'difficulty' => 4],
            ['name' => 'C', 'exam_date' => '2026-01-14', 'difficulty' => 2],
            ['name' => 'D', 'exam_date' => '2026-01-16', 'difficulty' => 5],
            ['name' => 'E', 'exam_date' => '2026-01-18', 'difficulty' => 3],
        ], '2026-01-05', 5);

        foreach ($result['days'] as $day) {
            foreach ($day['items'] as $item) {
                $this->assertSame(0, $item['minutes'] % 15, 'Durasi harus kelipatan 15 menit.');
            }

            $this->assertSame(300, $day['total_minutes']);
        }
    }

    public function test_hari_ujian_ditandai_dan_total_per_mata_kuliah_dihitung(): void
    {
        $result = $this->scheduler->schedule([
            ['name' => 'Algoritma', 'exam_date' => '2026-01-08', 'difficulty' => 4],
            ['name' => 'Sistem Operasi', 'exam_date' => '2026-01-10', 'difficulty' => 3],
        ], '2026-01-05', 4);

        $examDay = collect($result['days'])->firstWhere('date', '2026-01-08');

        $this->assertTrue($examDay['is_exam_day']);
        $this->assertSame(['Algoritma'], $examDay['exam_subjects']);

        $minutes = $this->minutesPerCourse($result['days']);

        $this->assertSame($minutes['Algoritma'], $result['totals'][0]['minutes']);
        $this->assertSame($minutes['Sistem Operasi'], $result['totals'][1]['minutes']);
    }
}
