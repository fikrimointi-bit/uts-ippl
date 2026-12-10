import './bootstrap';
import Alpine from 'alpinejs';

const addDays = (isoDate, days) => {
    const [year, month, day] = isoDate.split('-').map(Number);
    const date = new Date(year, month - 1, day + days);
    const pad = (value) => String(value).padStart(2, '0');

    return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
};

Alpine.data(
    'schedulerForm',
    (initialCourses, initialStartDate, initialHoursPerDay, today, maxCourses) => ({
        courses: [],
        nextId: 1,
        today,
        maxCourses,
        startDate: initialStartDate,
        hoursPerDay: String(initialHoursPerDay),

        init() {
            this.courses = (initialCourses || []).map((course, index) => ({
                id: index + 1,
                name: course.name ?? '',
                exam_date: course.exam_date ?? '',
                difficulty: String(course.difficulty ?? 3),
            }));

            if (this.courses.length === 0) {
                this.courses.push(this.blankCourse());
            }

            this.nextId = this.courses.length + 1;
        },

        blankCourse() {
            return { id: this.nextId++, name: '', exam_date: '', difficulty: '3' };
        },

        addCourse() {
            if (this.courses.length >= this.maxCourses) {
                return;
            }

            this.courses.push(this.blankCourse());
        },

        removeCourse(index) {
            if (this.courses.length <= 1) {
                return;
            }

            this.courses.splice(index, 1);
        },

        fillSample() {
            const sample = [
                { name: 'Kalkulus II', offset: 2, difficulty: '5' },
                { name: 'Basis Data', offset: 5, difficulty: '4' },
                { name: 'Jaringan Komputer', offset: 8, difficulty: '3' },
                { name: 'Statistika', offset: 12, difficulty: '2' },
            ];

            this.courses = sample.map((course) => ({
                id: this.nextId++,
                name: course.name,
                exam_date: addDays(this.today, course.offset),
                difficulty: course.difficulty,
            }));
        },
    }),
);

window.Alpine = Alpine;

Alpine.start();
