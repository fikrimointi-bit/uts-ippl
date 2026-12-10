<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScheduleRequest;
use App\Services\StudySchedulerService;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        return view('schedule', [
            'today' => $today,
            'startDate' => $today,
            'hoursPerDay' => 4,
            'coursesInput' => [
                ['name' => '', 'exam_date' => '', 'difficulty' => 3],
            ],
            'result' => null,
        ]);
    }

    public function generate(ScheduleRequest $request, StudySchedulerService $scheduler): View
    {
        $data = $request->validated();
        $courses = array_values($data['courses']);

        return view('schedule', [
            'today' => now()->toDateString(),
            'startDate' => $data['start_date'],
            'hoursPerDay' => (int) $data['hours_per_day'],
            'coursesInput' => $courses,
            'result' => $scheduler->schedule(
                $courses,
                $data['start_date'],
                (int) $data['hours_per_day'],
            ),
        ]);
    }
}
