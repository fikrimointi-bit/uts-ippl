@php
    $hasResult = $result !== null;
    $initialCourses = $hasResult ? $coursesInput : old('courses', $coursesInput);
    $initialStart = $hasResult ? $startDate : old('start_date', $startDate);
    $initialHours = $hasResult ? $hoursPerDay : old('hours_per_day', $hoursPerDay);

    $badge = [
        'indigo' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
        'violet' => 'bg-violet-50 text-violet-700 ring-violet-200',
        'sky' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'amber' => 'bg-amber-50 text-amber-800 ring-amber-200',
        'rose' => 'bg-rose-50 text-rose-700 ring-rose-200',
        'cyan' => 'bg-cyan-50 text-cyan-700 ring-cyan-200',
        'fuchsia' => 'bg-fuchsia-50 text-fuchsia-700 ring-fuchsia-200',
    ];
    $dot = [
        'indigo' => 'bg-indigo-500',
        'violet' => 'bg-violet-500',
        'sky' => 'bg-sky-500',
        'emerald' => 'bg-emerald-500',
        'amber' => 'bg-amber-500',
        'rose' => 'bg-rose-500',
        'cyan' => 'bg-cyan-500',
        'fuchsia' => 'bg-fuchsia-500',
    ];
    $bar = [
        'indigo' => 'bg-indigo-500',
        'violet' => 'bg-violet-500',
        'sky' => 'bg-sky-500',
        'emerald' => 'bg-emerald-500',
        'amber' => 'bg-amber-500',
        'rose' => 'bg-rose-500',
        'cyan' => 'bg-cyan-500',
        'fuchsia' => 'bg-fuchsia-500',
    ];

    $formatHours = function ($hours) {
        $value = rtrim(rtrim(number_format((float) $hours, 2, ',', '.'), '0'), ',');

        return $value === '' ? '0' : $value;
    };

    $maxCourseMinutes = $hasResult ? max(1, ...array_column($result['totals'], 'minutes')) : 1;
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Penjadwal belajar otomatis menjelang ujian untuk mahasiswa. Tanpa login, tanpa database.">
    <title>Penjadwal Belajar Menjelang Ujian</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-48 left-1/2 h-96 w-[52rem] -translate-x-1/2 rounded-full bg-indigo-200/50 blur-3xl"></div>
        <div class="absolute -right-24 top-40 h-80 w-80 rounded-full bg-violet-200/40 blur-3xl"></div>
        <div class="absolute -left-32 top-[32rem] h-72 w-72 rounded-full bg-sky-100/60 blur-3xl"></div>
    </div>

    <main class="mx-auto w-full max-w-5xl px-4 py-10 sm:px-6 lg:py-14">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <div class="grid size-11 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 text-white shadow-lg shadow-indigo-500/25">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">Penjadwal Belajar</h1>
                    <p class="text-sm text-slate-500">Bagi waktu belajar menjelang ujian, tanpa pusing.</p>
                </div>
            </div>

            <div class="inline-flex items-center gap-2 self-start rounded-full border border-slate-200 bg-white/80 px-3 py-1.5 text-xs font-semibold text-slate-600 shadow-sm backdrop-blur">
                <svg class="size-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                Zona waktu Asia/Makassar
            </div>
        </header>

        <section class="mt-8 rounded-2xl border border-slate-200/80 bg-white/90 p-5 shadow-xl shadow-slate-900/5 backdrop-blur sm:p-7">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Rencana belajar</h2>
                    <p class="mt-0.5 text-sm text-slate-500">Masukkan mata kuliah dan waktu yang kamu punya.</p>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-100">
                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    Tanpa login
                </span>
            </div>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <p class="flex items-center gap-2 font-semibold">
                        <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                        Periksa kembali isianmu
                    </p>
                    <ul class="mt-2 list-disc space-y-1 pl-6">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('schedule.generate') }}" class="mt-6"
                  x-data="schedulerForm(@js($initialCourses), @js($initialStart), @js($initialHours), @js($today), @js(config('study.max_courses')))">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="start_date" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal mulai</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                </svg>
                            </span>
                            <input id="start_date" name="start_date" type="date" required x-model="startDate"
                                   class="field pl-9 @error('start_date') field-error @enderror">
                        </div>
                        @error('start_date')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="hours_per_day" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">Jam belajar per hari</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </span>
                            <input id="hours_per_day" name="hours_per_day" type="number" required
                                   min="{{ config('study.hours_per_day.min') }}" max="{{ config('study.hours_per_day.max') }}"
                                   step="1" inputmode="numeric" x-model="hoursPerDay"
                                   class="field pl-9 pr-12 @error('hours_per_day') field-error @enderror">
                            <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-xs font-semibold text-slate-400">jam</span>
                        </div>
                        @error('hours_per_day')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-7 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-bold text-slate-800">Mata kuliah</h3>
                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-500" x-text="`${courses.length}/${maxCourses}`"></span>
                    </div>
                    <p class="text-xs text-slate-400">Mata kuliah hanya dijadwalkan sampai sehari sebelum ujian.</p>
                </div>

                <div class="mt-3 space-y-3">
                    <template x-for="(course, index) in courses" :key="course.id">
                        <div class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-3 md:grid-cols-[minmax(0,1fr)_10.5rem_11rem_2.5rem] md:items-end">
                            <div>
                                <label class="mb-1 block text-xs font-medium text-slate-500" :for="`course-name-${course.id}`">Nama mata kuliah</label>
                                <input :id="`course-name-${course.id}`" :name="`courses[${index}][name]`" type="text"
                                       x-model="course.name" required maxlength="100" placeholder="cth. Kalkulus II" class="field">
                            </div>

                            <div>
                                <label class="mb-1 block text-xs font-medium text-slate-500" :for="`course-date-${course.id}`">Tanggal ujian</label>
                                <input :id="`course-date-${course.id}`" :name="`courses[${index}][exam_date]`" type="date"
                                       x-model="course.exam_date" :min="startDate" required class="field">
                            </div>

                            <div>
                                <label class="mb-1 block text-xs font-medium text-slate-500" :for="`course-difficulty-${course.id}`">Kesulitan</label>
                                <select :id="`course-difficulty-${course.id}`" :name="`courses[${index}][difficulty]`"
                                        x-model="course.difficulty" required class="field">
                                    <option value="1">1 · Sangat mudah</option>
                                    <option value="2">2 · Mudah</option>
                                    <option value="3">3 · Sedang</option>
                                    <option value="4">4 · Sulit</option>
                                    <option value="5">5 · Sangat sulit</option>
                                </select>
                            </div>

                            <button type="button" @click="removeCourse(index)" :disabled="courses.length <= 1"
                                    class="inline-flex h-[38px] items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-400 shadow-sm transition hover:border-rose-200 hover:text-rose-600 disabled:cursor-not-allowed disabled:opacity-40"
                                    title="Hapus mata kuliah" aria-label="Hapus mata kuliah">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </div>
                    </template>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-2">
                    <button type="button" @click="addCourse()" :disabled="courses.length >= maxCourses"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-indigo-200 bg-indigo-50/60 px-3 py-2 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-100 disabled:cursor-not-allowed disabled:opacity-50">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Tambah mata kuliah
                    </button>

                    <button type="button" @click="fillSample()"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-violet-200 hover:text-violet-700">
                        <svg class="size-4 text-violet-500" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z" />
                        </svg>
                        Isi data contoh
                    </button>

                    <span class="flex-1"></span>

                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-indigo-500/25 transition hover:from-indigo-500 hover:to-violet-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/20">
                        Buat jadwal belajar
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </button>
                </div>
            </form>
        </section>

        @if ($hasResult)
            <section class="mt-8 space-y-6">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-extrabold tracking-tight text-slate-900">Jadwal belajar kamu</h2>
                        <p class="mt-0.5 text-sm text-slate-500">
                            {{ \Illuminate\Support\Carbon::parse($result['start_date'])->locale('id')->translatedFormat('j M Y') }}
                            @if ($result['end_date'])
                                – {{ \Illuminate\Support\Carbon::parse($result['end_date'])->locale('id')->translatedFormat('j M Y') }}
                            @endif
                            · {{ $result['hours_per_day'] }} jam per hari
                        </p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-indigo-100 bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-700">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        {{ count($result['days']) }} hari · {{ $formatHours($result['total_minutes'] / 60) }} jam total
                    </span>
                </div>

                <div class="rounded-2xl border border-slate-200/80 bg-white/90 p-5 shadow-xl shadow-slate-900/5 backdrop-blur sm:p-6">
                    <div class="flex items-center gap-2">
                        <svg class="size-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                        <h3 class="text-sm font-bold text-slate-800">Total per mata kuliah</h3>
                    </div>

                    @if ($result['totals'] === [])
                        <p class="mt-3 text-sm text-slate-500">Belum ada mata kuliah yang bisa dijadwalkan.</p>
                    @else
                        <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($result['totals'] as $course)
                                <div class="rounded-xl border border-slate-200 bg-white p-4">
                                    <div class="flex items-start justify-between gap-2">
                                        <span class="inline-flex max-w-full items-center gap-1.5 rounded-full px-2 py-0.5 text-xs font-semibold ring-1 {{ $badge[$course['color']] }}">
                                            <span class="size-1.5 shrink-0 rounded-full {{ $dot[$course['color']] }}"></span>
                                            <span class="truncate">{{ $course['name'] }}</span>
                                        </span>
                                    </div>
                                    <p class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">
                                        {{ $formatHours($course['hours']) }}<span class="ml-1 text-xs font-semibold text-slate-400">jam</span>
                                    </p>
                                    <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500">
                                        <x-stars :value="$course['difficulty']" />
                                        <span>ujian {{ $course['exam_date_label'] }}</span>
                                    </div>
                                    <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full {{ $bar[$course['color']] }}"
                                             style="width: {{ $course['minutes'] > 0 ? max(4, round($course['minutes'] / $maxCourseMinutes * 100)) : 0 }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white/90 shadow-xl shadow-slate-900/5 backdrop-blur">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-4 sm:px-6">
                        <div>
                            <h3 class="text-sm font-bold text-slate-800">Tabel harian</h3>
                            <p class="mt-0.5 text-xs text-slate-500">Durasi sudah dibulatkan ke kelipatan 15 menit.</p>
                        </div>
                        <span class="text-xs text-slate-400 sm:hidden">Geser tabel ke samping →</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[720px] text-left text-sm">
                            <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th scope="col" class="px-5 py-3 sm:px-6">Tanggal</th>
                                    <th scope="col" class="px-4 py-3">Mata kuliah</th>
                                    <th scope="col" class="px-4 py-3">Durasi</th>
                                    <th scope="col" class="px-5 py-3 text-right sm:px-6">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($result['days'] as $day)
                                    @php
                                        $items = $day['items'];
                                        $span = max(1, count($items));
                                        $rowTint = $day['is_exam_day'] ? 'bg-amber-50/60' : '';
                                    @endphp

                                    <tr class="{{ $rowTint }}">
                                        <td rowspan="{{ $span }}" class="align-top px-5 py-4 sm:px-6">
                                            <p class="font-semibold text-slate-800">{{ $day['date_label'] }}</p>
                                            @if ($day['is_exam_day'])
                                                <span class="mt-1.5 inline-flex items-center gap-1 rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-bold text-amber-800 ring-1 ring-amber-200">
                                                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                                    </svg>
                                                    Hari ujian
                                                </span>
                                                <p class="mt-1 text-xs text-amber-700">{{ implode(', ', $day['exam_subjects']) }}</p>
                                            @endif
                                        </td>

                                        @if ($items !== [])
                                            <td class="px-4 py-4">
                                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 {{ $badge[$items[0]['color']] }}">
                                                    <span class="size-1.5 shrink-0 rounded-full {{ $dot[$items[0]['color']] }}"></span>
                                                    {{ $items[0]['name'] }}
                                                </span>
                                                <span class="mt-1 block text-xs text-slate-400">ujian {{ \Illuminate\Support\Carbon::parse($items[0]['exam_date'])->locale('id')->translatedFormat('j M') }}</span>
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-4 font-semibold text-slate-700">{{ $items[0]['minutes'] }} menit</td>
                                            <td rowspan="{{ $span }}" class="whitespace-nowrap px-5 py-4 text-right align-top sm:px-6">
                                                <span class="text-base font-extrabold text-slate-900">{{ $formatHours($day['total_hours']) }}</span>
                                                <span class="text-xs font-semibold text-slate-400">jam</span>
                                            </td>
                                        @else
                                            <td colspan="3" class="px-4 py-4 text-sm text-slate-400">Tidak ada sesi belajar.</td>
                                        @endif
                                    </tr>

                                    @foreach (array_slice($items, 1) as $item)
                                        <tr class="{{ $rowTint }}">
                                            <td class="px-4 py-4">
                                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 {{ $badge[$item['color']] }}">
                                                    <span class="size-1.5 shrink-0 rounded-full {{ $dot[$item['color']] }}"></span>
                                                    {{ $item['name'] }}
                                                </span>
                                                <span class="mt-1 block text-xs text-slate-400">ujian {{ \Illuminate\Support\Carbon::parse($item['exam_date'])->locale('id')->translatedFormat('j M') }}</span>
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-4 font-semibold text-slate-700">{{ $item['minutes'] }} menit</td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($result['days'] === [])
                        <div class="px-6 py-10 text-center text-sm text-slate-500">
                            Tidak ada hari belajar yang bisa dijadwalkan. Pastikan tanggal ujian berada setelah tanggal mulai.
                        </div>
                    @endif
                </div>
            </section>
        @endif

        <footer class="mt-10 flex flex-col items-center gap-1 text-center text-xs text-slate-400">
            <p>Jadwal dihitung otomatis dari kesulitan dan kedekatan tanggal ujian.</p>
            <p>Tanpa login, tanpa database — data tidak disimpan.</p>
        </footer>
    </main>
</body>
</html>
