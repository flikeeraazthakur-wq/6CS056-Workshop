<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Manage and search your training courses.</p>
        </div>
        <a
            class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto"
            href="{{ route('courses.create') }}"
        >Add Course</a>
    </div>

    <div class="mb-5">
        <label for="course-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            autocomplete="off"
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
        >
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full min-w-[780px] divide-y divide-gray-200 text-left text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">ID</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Name</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Duration (weeks)</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Fee</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Difficulty</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Active</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse ($courses as $course)
                    <tr class="border-b border-gray-100 transition hover:bg-gray-50">
                        <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->id }}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->duration }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->fee }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->difficulty }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <div class="flex items-center gap-3">
                                <a class="text-sm font-medium text-blue-700 hover:text-blue-900 hover:underline" href="{{ route('courses.show', $course) }}">View</a>
                                <a class="text-sm font-medium text-blue-700 hover:text-blue-900 hover:underline" href="{{ route('courses.edit', $course) }}">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" confirm-message="Delete this course?" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="border-b border-gray-100">
                        <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            courseController?.abort();
            courseController = new AbortController();
            const params = new URLSearchParams({ search });
            const url = @json(route('courses.search')) + '?' + params.toString();

            try {
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    signal: courseController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Course search failed with status ${response.status}`);
                }

                const courses = await response.json();
                courseResults.replaceChildren();

                if (courses.length === 0) {
                    courseResults.append(makeCourseMessage('No courses found.'));
                    return;
                }

                courses.forEach(course => courseResults.append(buildTableRow(course)));
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Unable to search courses:', error);
                courseResults.replaceChildren(makeCourseMessage('Unable to load courses. Please try again.'));
            }
        }

        function makeCourseMessage(message) {
            const row = document.createElement('tr');
            row.className = 'border-b border-gray-100';
            const cell = document.createElement('td');
            cell.colSpan = 7;
            cell.className = 'px-4 py-8 text-center text-sm text-gray-500';
            cell.textContent = message;
            row.append(cell);

            return row;
        }

        function buildTableRow(course) {
            const row = document.createElement('tr');
            row.className = 'border-b border-gray-100 transition hover:bg-gray-50';

            [course.id, course.name, course.duration, `Rs. ${Number(course.fee).toFixed(2)}`,
                course.difficulty, course.is_active ? 'Yes' : 'No'].forEach(value => {
                const cell = document.createElement('td');
                cell.className = 'whitespace-nowrap px-4 py-3 text-gray-700';
                cell.textContent = String(value);
                row.append(cell);
            });

            const actionsCell = document.createElement('td');
            actionsCell.className = 'whitespace-nowrap px-4 py-3';
            const actions = document.createElement('div');
            actions.className = 'flex items-center gap-3';

            [
                ['View', `/courses/${encodeURIComponent(course.id)}`],
                ['Edit', `/courses/${encodeURIComponent(course.id)}/edit`],
            ].forEach(([label, href]) => {
                const link = document.createElement('a');
                link.className = 'text-sm font-medium text-blue-700 hover:text-blue-900 hover:underline';
                link.textContent = label;
                link.href = href;
                actions.append(link);
            });

            const form = document.createElement('form');
            form.action = `/courses/${encodeURIComponent(course.id)}`;
            form.method = 'POST';
            form.className = 'inline-flex';
            form.addEventListener('submit', event => {
                if (!confirm('Delete this course?')) {
                    event.preventDefault();
                }
            });

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = document.querySelector('meta[name="csrf-token"]').content;
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            const button = document.createElement('button');
            button.type = 'submit';
            button.className = 'inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600';
            button.textContent = 'Delete';
            form.append(csrfInput, methodInput, button);
            actions.append(form);
            actionsCell.append(actions);
            row.append(actionsCell);

            return row;
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            courseController?.abort();
            const search = this.value;

            searchTimeout = setTimeout(() => searchCourses(search), 300);
        });
    </script>
</x-layouts.app>
