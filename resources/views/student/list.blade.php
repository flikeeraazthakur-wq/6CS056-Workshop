<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Browse, search, and manage institute students.</p>
        </div>
        <a
            class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto"
            href="{{ route('students.create') }}"
        >Add Student</a>
    </div>

    <div class="mb-5">
        <label for="student-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            autocomplete="off"
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
        >
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full min-w-[640px] divide-y divide-gray-200 text-left text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">ID</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Name</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Email</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Phone</th>
                    <th class="whitespace-nowrap px-4 py-3 font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body" aria-live="polite">
            </tbody>
        </table>
    </div>

    <div id="student-pagination" class="mt-5 flex items-center justify-center gap-4" aria-label="Student pages">
        <button
            type="button"
            id="student-previous"
            class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50"
            disabled
        >
            Previous
        </button>
        <span id="student-page" class="min-w-16 text-center text-sm font-medium text-gray-700">Page 1</span>
        <button
            type="button"
            id="student-next"
            class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50"
            disabled
        >
            Next
        </button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            studentController?.abort();
            studentController = new AbortController();
            const search = document.querySelector('#student-search').value;
            const params = new URLSearchParams({ page: String(page) });

            if (search.trim() !== '') {
                params.set('search', search);
            }

            const url = @json(route('students.data')) + '?' + params.toString();

            try {
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Student request failed with status ${response.status}`);
                }

                const data = await response.json();
                renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Unable to load students:', error);
                const tableBody = document.querySelector('#student-table-body');
                tableBody.replaceChildren();
                const row = document.createElement('tr');
                row.className = 'border-b border-gray-100';
                const cell = document.createElement('td');
                cell.colSpan = 5;
                cell.className = 'px-4 py-8 text-center text-sm text-gray-500';
                cell.textContent = 'Unable to load students. Please try again.';
                row.append(cell);
                tableBody.append(row);
            }
        }

        function renderStudents(data) {
            const tableBody = document.querySelector('#student-table-body');
            tableBody.replaceChildren();

            if (data.students.length === 0) {
                const row = document.createElement('tr');
                row.className = 'border-b border-gray-100';
                const cell = document.createElement('td');
                cell.colSpan = 5;
                cell.className = 'px-4 py-8 text-center text-sm text-gray-500';
                cell.textContent = 'No students found.';
                row.append(cell);
                tableBody.append(row);
                return;
            }

            data.students.forEach(student => {
                const row = document.createElement('tr');
                row.className = 'border-b border-gray-100 transition hover:bg-gray-50';
                [student.id, student.name, student.email, student.phone].forEach(value => {
                    const cell = document.createElement('td');
                    cell.className = 'whitespace-nowrap px-4 py-3 text-gray-700';
                    cell.textContent = String(value ?? '');
                    row.append(cell);
                });

                const actionsCell = document.createElement('td');
                actionsCell.className = 'whitespace-nowrap px-4 py-3';
                const actions = document.createElement('div');
                actions.className = 'flex items-center gap-3';

                [
                    ['View', `/students/${encodeURIComponent(student.id)}`],
                    ['Edit', `/students/${encodeURIComponent(student.id)}/edit`],
                ].forEach(([label, href]) => {
                    const link = document.createElement('a');
                    link.className = 'text-sm font-medium text-blue-700 hover:text-blue-900 hover:underline';
                    link.textContent = label;
                    link.href = href;
                    actions.append(link);
                });

                const form = document.createElement('form');
                form.action = `/students/${encodeURIComponent(student.id)}`;
                form.method = 'POST';
                form.className = 'inline-flex';
                form.addEventListener('submit', event => {
                    if (!confirm('Delete this student?')) {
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
                tableBody.append(row);
            });
        }

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage === 1;
            document.querySelector('#student-next').disabled = currentPage === lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage}`;
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentController?.abort();
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    </script>
</x-layouts.app>
