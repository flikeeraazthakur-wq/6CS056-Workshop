<x-layouts.app title="Course Details">
    <div class="mx-auto w-full max-w-4xl">
        <h1 class="mb-6 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Course Details</h1>
        <dl class="grid grid-cols-1 gap-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:grid-cols-2 sm:p-6">
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">ID</dt>
                <dd class="mt-1 font-semibold text-gray-900">{{ $course->id }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Name</dt>
                <dd class="mt-1 break-words font-semibold text-gray-900">{{ $course->name }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4 sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Description</dt>
                <dd class="mt-1 break-words font-semibold text-gray-900">{{ $course->description ?? 'Not provided' }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Duration (weeks)</dt>
                <dd class="mt-1 font-semibold text-gray-900">{{ $course->duration }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Fee</dt>
                <dd class="mt-1 font-semibold text-gray-900">{{ $course->fee }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Difficulty</dt>
                <dd class="mt-1 font-semibold text-gray-900">{{ $course->difficulty }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Active</dt>
                <dd class="mt-1 font-semibold text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>
        </dl>
        <div class="mt-5 flex flex-col gap-3 sm:flex-row">
            <a
                class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto"
                href="{{ route('courses.edit', $course) }}"
            >Edit Course</a>
            <a
                class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto"
                href="{{ route('courses.index') }}"
            >Back to Courses</a>
        </div>
    </div>
</x-layouts.app>
