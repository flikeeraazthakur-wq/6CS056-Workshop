<x-layouts.app title="Student Details">
    <div class="mx-auto w-full max-w-4xl">
        <h1 class="mb-6 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Student Details</h1>
        <dl class="grid grid-cols-1 gap-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:grid-cols-2 sm:p-6">
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">ID</dt>
                <dd class="mt-1 font-semibold text-gray-900">{{ $student->id }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Name</dt>
                <dd class="mt-1 break-words font-semibold text-gray-900">{{ $student->name }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Email</dt>
                <dd class="mt-1 break-words font-semibold text-gray-900">{{ $student->email }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Phone</dt>
                <dd class="mt-1 font-semibold text-gray-900">{{ $student->phone }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4 sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Address</dt>
                <dd class="mt-1 break-words font-semibold text-gray-900">{{ $student->address ?? 'Not provided' }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Date of birth</dt>
                <dd class="mt-1 font-semibold text-gray-900">{{ $student->date_of_birth?->format('Y-m-d') ?? 'Not provided' }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Age</dt>
                <dd class="mt-1 font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
            </div>
        </dl>
        <div class="mt-5 flex flex-col gap-3 sm:flex-row">
            <a
                class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto"
                href="{{ route('students.edit', $student) }}"
            >Edit Student</a>
            <a
                class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto"
                href="{{ route('students.index') }}"
            >Back to Students</a>
        </div>
    </div>
</x-layouts.app>
