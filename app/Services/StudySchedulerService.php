<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

class StudySchedulerService
{
    /**
     * Susun jadwal belajar harian untuk sekumpulan mata kuliah.
     *
     * @param  array<int, array{name: string, exam_date: string, difficulty: int|string}>  $courses
     * @return array{
     *     days: array<int, array<string, mixed>>,
     *     totals: array<int, array<string, mixed>>,
     *     total_minutes: int,
     *     exam_dates: array<int, string>,
     *     start_date: string,
     *     end_date: string|null,
     *     hours_per_day: int,
     *     daily_minutes: int
     * }
     */
    public function schedule(array $courses, CarbonInterface|string $startDate, int $hoursPerDay): array
    {
        $start = $this->toDate($startDate);
        $dailyMinutes = $hoursPerDay * 60;
        $step = (int) config('study.rounding_minutes', 15);

        if ($courses === []) {
            return $this->emptyResult($start, $hoursPerDay);
        }

        $normalized = $this->normalizeCourses($courses);

        $examDates = array_map(
            fn (array $course) => $course['exam_date']->toDateString(),
            $normalized
        );
        $examDates = array_values(array_unique($examDates));
        sort($examDates);

        $lastExamDate = CarbonImmutable::parse(max($examDates))->startOfDay();
        $lastStudyDate = $lastExamDate->subDay();

        $days = [];

        if ($lastStudyDate->greaterThanOrEqualTo($start)) {
            for ($day = $start; $day->lessThanOrEqualTo($lastStudyDate); $day = $day->addDay()) {
                $daySchedule = $this->buildDay($day, $normalized, $dailyMinutes, $step);

                if ($daySchedule['items'] !== []) {
                    $days[] = $daySchedule;
                }
            }
        }

        return [
            'days' => $days,
            'totals' => $this->totalsByCourse($normalized, $days),
            'total_minutes' => array_sum(array_column($days, 'total_minutes')),
            'exam_dates' => $examDates,
            'start_date' => $start->toDateString(),
            'end_date' => $lastStudyDate->greaterThanOrEqualTo($start) ? $lastStudyDate->toDateString() : null,
            'hours_per_day' => $hoursPerDay,
            'daily_minutes' => $dailyMinutes,
        ];
    }

    /**
     * Skor harian: kesulitan x (1 + bobot_proximity / hari menuju ujian).
     */
    public function score(int $difficulty, int $daysUntilExam): float
    {
        $weight = (float) config('study.proximity_weight', 1.0);
        $daysUntilExam = max(1, $daysUntilExam);

        return $difficulty * (1 + $weight / $daysUntilExam);
    }

    /**
     * @param  array<int, array{name: string, exam_date: string, difficulty: int|string}>  $courses
     * @return array<int, array{name: string, exam_date: CarbonImmutable, difficulty: int, color: string}>
     */
    private function normalizeCourses(array $courses): array
    {
        $colors = config('study.colors', ['indigo']);
        $normalized = [];

        foreach (array_values($courses) as $index => $course) {
            $normalized[] = [
                'name' => trim((string) ($course['name'] ?? '')),
                'exam_date' => $this->toDate($course['exam_date'] ?? null),
                'difficulty' => (int) ($course['difficulty'] ?? 1),
                'color' => $colors[$index % count($colors)],
            ];
        }

        return $normalized;
    }

    /**
     * @param  array<int, array{name: string, exam_date: CarbonImmutable, difficulty: int, color: string}>  $courses
     * @return array<string, mixed>
     */
    private function buildDay(CarbonImmutable $day, array $courses, int $dailyMinutes, int $step): array
    {
        $scores = [];
        $eligible = [];

        foreach ($courses as $index => $course) {
            if (! $course['exam_date']->greaterThan($day)) {
                continue;
            }

            $scores[$index] = $this->score(
                $course['difficulty'],
                (int) $day->diffInDays($course['exam_date'])
            );
            $eligible[$index] = $course;
        }

        $allocation = $this->allocate(array_values($scores), $dailyMinutes, $step);
        $allocation = array_combine(array_keys($scores), $allocation) ?: [];

        $items = [];

        foreach ($eligible as $index => $course) {
            $minutes = $allocation[$index] ?? 0;

            if ($minutes <= 0) {
                continue;
            }

            $items[] = [
                'name' => $course['name'],
                'color' => $course['color'],
                'difficulty' => $course['difficulty'],
                'exam_date' => $course['exam_date']->toDateString(),
                'minutes' => $minutes,
            ] + ['score' => round($scores[$index], 4)];
        }

        // Mata kuliah dengan skor tertinggi tampil lebih dulu.
        usort($items, fn (array $a, array $b) => $b['score'] <=> $a['score']);

        $examSubjects = array_values(array_map(
            fn (array $course) => $course['name'],
            array_filter($courses, fn (array $course) => $course['exam_date']->isSameDay($day))
        ));

        return [
            'date' => $day->toDateString(),
            'date_label' => $day->locale('id')->translatedFormat('l, j F Y'),
            'is_exam_day' => $examSubjects !== [],
            'exam_subjects' => $examSubjects,
            'items' => $items,
            'total_minutes' => array_sum(array_column($items, 'minutes')),
            'total_hours' => round(array_sum(array_column($items, 'minutes')) / 60, 2),
        ];
    }

    /**
     * Bagi total menit proporsional terhadap skor, lalu bulatkan ke kelipatan
     * $step. Sisa pembulatan diberikan kepada skor tertinggi.
     *
     * @param  array<int, float>  $scores
     * @return array<int, int>
     */
    private function allocate(array $scores, int $totalMinutes, int $step): array
    {
        $count = count($scores);

        if ($count === 0) {
            return [];
        }

        $totalScore = array_sum($scores);

        if ($totalScore <= 0) {
            return array_fill(0, $count, 0);
        }

        $minutes = [];

        foreach ($scores as $index => $score) {
            $raw = $totalMinutes * $score / $totalScore;
            $minutes[$index] = (int) (round($raw / $step) * $step);
        }

        $topIndex = array_search(max($scores), $scores, true);
        $remainder = $totalMinutes - array_sum($minutes);
        $minutes[$topIndex] += $remainder;

        // Pada kasus ekstrem (mis. 8 mata kuliah dengan 1 jam per hari), hasil
        // pembulatan bisa melebihi total harian. Ambil kembali kelebihannya
        // dari alokasi terbesar agar tidak ada durasi negatif.
        if ($minutes[$topIndex] < 0) {
            $deficit = -$minutes[$topIndex];
            $minutes[$topIndex] = 0;

            arsort($scores);

            foreach (array_keys($scores) as $index) {
                if ($deficit <= 0) {
                    break;
                }

                $take = min($minutes[$index], $deficit);
                $minutes[$index] -= $take;
                $deficit -= $take;
            }
        }

        return $minutes;
    }

    /**
     * @param  array<int, array{name: string, exam_date: CarbonImmutable, difficulty: int, color: string}>  $courses
     * @param  array<int, array<string, mixed>>  $days
     * @return array<int, array<string, mixed>>
     */
    private function totalsByCourse(array $courses, array $days): array
    {
        $minutesByName = [];

        foreach ($days as $day) {
            foreach ($day['items'] as $item) {
                $minutesByName[$item['name']] = ($minutesByName[$item['name']] ?? 0) + $item['minutes'];
            }
        }

        $totals = [];

        foreach ($courses as $course) {
            $minutes = $minutesByName[$course['name']] ?? 0;

            $totals[] = [
                'name' => $course['name'],
                'color' => $course['color'],
                'difficulty' => $course['difficulty'],
                'exam_date' => $course['exam_date']->toDateString(),
                'exam_date_label' => $course['exam_date']->locale('id')->translatedFormat('j F Y'),
                'minutes' => $minutes,
                'hours' => round($minutes / 60, 2),
            ];
        }

        return $totals;
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyResult(CarbonImmutable $start, int $hoursPerDay): array
    {
        return [
            'days' => [],
            'totals' => [],
            'total_minutes' => 0,
            'exam_dates' => [],
            'start_date' => $start->toDateString(),
            'end_date' => null,
            'hours_per_day' => $hoursPerDay,
            'daily_minutes' => $hoursPerDay * 60,
        ];
    }

    private function toDate(CarbonInterface|string|null $value): CarbonImmutable
    {
        if ($value instanceof CarbonInterface) {
            return CarbonImmutable::instance($value)->startOfDay();
        }

        return CarbonImmutable::parse((string) $value, config('study.timezone', config('app.timezone')))->startOfDay();
    }
}
