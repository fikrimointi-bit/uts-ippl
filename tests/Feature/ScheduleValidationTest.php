<?php

namespace Tests\Feature;

use Tests\TestCase;

class ScheduleValidationTest extends TestCase
{
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'start_date' => '2026-01-05',
            'hours_per_day' => 4,
            'courses' => [
                ['name' => 'Kalkulus', 'exam_date' => '2026-01-10', 'difficulty' => 5],
                ['name' => 'Basis Data', 'exam_date' => '2026-01-12', 'difficulty' => 3],
                ['name' => 'Jaringan', 'exam_date' => '2026-01-15', 'difficulty' => 2],
            ],
        ], $overrides);
    }

    public function test_tanggal_ujian_sebelum_tanggal_mulai_ditolak(): void
    {
        $response = $this->post('/', $this->validPayload([
            'courses' => [
                ['name' => 'Kalkulus', 'exam_date' => '2026-01-04', 'difficulty' => 5],
            ],
        ]));

        $response->assertSessionHasErrors([
            'courses.0.exam_date' => 'Tanggal ujian tidak boleh sebelum tanggal mulai.',
        ]);
    }

    public function test_nama_wajib_diisi(): void
    {
        $response = $this->post('/', $this->validPayload([
            'courses' => [
                ['name' => '', 'exam_date' => '2026-01-10', 'difficulty' => 3],
            ],
        ]));

        $response->assertSessionHasErrors([
            'courses.0.name' => 'Nama mata kuliah wajib diisi.',
        ]);
    }

    public function test_kesulitan_harus_antara_satu_dan_lima(): void
    {
        $response = $this->post('/', $this->validPayload([
            'courses' => [
                ['name' => 'Kalkulus', 'exam_date' => '2026-01-10', 'difficulty' => 6],
            ],
        ]));

        $response->assertSessionHasErrors([
            'courses.0.difficulty' => 'Tingkat kesulitan harus bernilai 1 sampai 5.',
        ]);
    }

    public function test_jam_belajar_per_hari_harus_antara_satu_dan_dua_belas(): void
    {
        foreach ([0, 13] as $hours) {
            $this->post('/', $this->validPayload(['hours_per_day' => $hours]))
                ->assertSessionHasErrors([
                    'hours_per_day' => 'Jam belajar per hari harus antara 1 dan 12 jam.',
                ]);
        }
    }

    public function test_format_tanggal_tidak_valid_ditolak(): void
    {
        $response = $this->post('/', $this->validPayload([
            'courses' => [
                ['name' => 'Kalkulus', 'exam_date' => '10-01-2026', 'difficulty' => 5],
            ],
        ]));

        $response->assertSessionHasErrors([
            'courses.0.exam_date' => 'Format tanggal ujian tidak valid.',
        ]);
    }

    public function test_input_valid_menampilkan_jadwal(): void
    {
        $response = $this->post('/', $this->validPayload());

        $response->assertOk();
        $response->assertSee('Kalkulus');
        $response->assertSee('Basis Data');
        $response->assertSee('Jaringan');
        $response->assertSee('Total per mata kuliah');
    }

    public function test_halaman_awal_tampil_dengan_form_kosong(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Penjadwal Belajar')
            ->assertSee('Isi data contoh');
    }
}
