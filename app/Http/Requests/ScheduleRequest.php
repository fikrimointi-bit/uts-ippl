<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'start_date' => ['required', 'date_format:Y-m-d'],
            'hours_per_day' => [
                'required',
                'integer',
                'between:'.config('study.hours_per_day.min').','.config('study.hours_per_day.max'),
            ],
            'courses' => ['required', 'array', 'min:1', 'max:'.config('study.max_courses')],
            'courses.*.name' => ['required', 'string', 'max:100'],
            'courses.*.exam_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'courses.*.difficulty' => ['required', 'integer', 'between:1,5'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date_format' => 'Format tanggal mulai tidak valid.',

            'hours_per_day.required' => 'Jam belajar per hari wajib diisi.',
            'hours_per_day.integer' => 'Jam belajar per hari harus berupa angka bulat.',
            'hours_per_day.between' => 'Jam belajar per hari harus antara 1 dan 12 jam.',

            'courses.required' => 'Tambahkan minimal satu mata kuliah.',
            'courses.min' => 'Tambahkan minimal satu mata kuliah.',
            'courses.max' => 'Maksimal 8 mata kuliah dalam satu jadwal.',
            'courses.array' => 'Daftar mata kuliah tidak valid.',

            'courses.*.name.required' => 'Nama mata kuliah wajib diisi.',
            'courses.*.name.string' => 'Nama mata kuliah tidak valid.',
            'courses.*.name.max' => 'Nama mata kuliah maksimal 100 karakter.',

            'courses.*.exam_date.required' => 'Tanggal ujian wajib diisi.',
            'courses.*.exam_date.date_format' => 'Format tanggal ujian tidak valid.',
            'courses.*.exam_date.after_or_equal' => 'Tanggal ujian tidak boleh sebelum tanggal mulai.',

            'courses.*.difficulty.required' => 'Tingkat kesulitan wajib dipilih.',
            'courses.*.difficulty.integer' => 'Tingkat kesulitan tidak valid.',
            'courses.*.difficulty.between' => 'Tingkat kesulitan harus bernilai 1 sampai 5.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'start_date' => 'tanggal mulai',
            'hours_per_day' => 'jam belajar per hari',
            'courses' => 'mata kuliah',
            'courses.*.name' => 'nama mata kuliah',
            'courses.*.exam_date' => 'tanggal ujian',
            'courses.*.difficulty' => 'tingkat kesulitan',
        ];
    }
}
