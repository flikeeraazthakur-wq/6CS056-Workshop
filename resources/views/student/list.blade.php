<x-layouts.app title="Students">
    <div class="page-header">
        <h1>Students</h1>
        <a class="button" href="{{ route('students.create') }}">Create Student</a>
    </div>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            autocomplete="off"
        >
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body" aria-live="polite">
            </tbody>
        </table>
    </div>

    <div id="student-pagination" class="pagination-controls" aria-label="Student pages">
        <button type="button" id="student-previous" class="button button-secondary" disabled>
            Previous
        </button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="button button-secondary" disabled>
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
                const cell = document.createElement('td');
                cell.colSpan = 5;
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
                const cell = document.createElement('td');
                cell.colSpan = 5;
                cell.textContent = 'No students found.';
                row.append(cell);
                tableBody.append(row);
                return;
            }

            data.students.forEach(student => {
                const row = document.createElement('tr');
                [student.id, student.name, student.email, student.phone].forEach(value => {
                    const cell = document.createElement('td');
                    cell.textContent = String(value ?? '');
                    row.append(cell);
                });

                const actionsCell = document.createElement('td');
                const actions = document.createElement('div');
                actions.className = 'actions';

                [
                    ['View', `/students/${encodeURIComponent(student.id)}`],
                    ['Edit', `/students/${encodeURIComponent(student.id)}/edit`],
                ].forEach(([label, href]) => {
                    const link = document.createElement('a');
                    link.textContent = label;
                    link.href = href;
                    actions.append(link);
                });

                const form = document.createElement('form');
                form.action = `/students/${encodeURIComponent(student.id)}`;
                form.method = 'POST';
                form.className = 'inline-form';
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
                button.className = 'button button-danger';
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
