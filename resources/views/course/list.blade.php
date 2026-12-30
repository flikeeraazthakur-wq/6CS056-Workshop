<x-layouts.app title="Courses">
    <div class="page-header">
        <h1>Courses</h1>
        <a class="button" href="{{ route('courses.create') }}">Create Course</a>
    </div>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            autocomplete="off"
        >
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Duration (weeks)</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }}</td>
                        <td>{{ $course->fee }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('courses.show', $course) }}">View</a>
                                <a href="{{ route('courses.edit', $course) }}">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" confirm-message="Delete this course?" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No courses found.</td>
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
            const cell = document.createElement('td');
            cell.colSpan = 7;
            cell.textContent = message;
            row.append(cell);

            return row;
        }

        function buildTableRow(course) {
            const row = document.createElement('tr');

            [course.id, course.name, course.duration, `Rs. ${Number(course.fee).toFixed(2)}`,
                course.difficulty, course.is_active ? 'Yes' : 'No'].forEach(value => {
                const cell = document.createElement('td');
                cell.textContent = String(value);
                row.append(cell);
            });

            const actionsCell = document.createElement('td');
            const actions = document.createElement('div');
            actions.className = 'actions';

            [
                ['View', `/courses/${encodeURIComponent(course.id)}`],
                ['Edit', `/courses/${encodeURIComponent(course.id)}/edit`],
            ].forEach(([label, href]) => {
                const link = document.createElement('a');
                link.textContent = label;
                link.href = href;
                actions.append(link);
            });

            const form = document.createElement('form');
            form.action = `/courses/${encodeURIComponent(course.id)}`;
            form.method = 'POST';
            form.className = 'inline-form';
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
            button.className = 'button button-danger';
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
