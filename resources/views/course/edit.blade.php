<x-layouts.app title="Edit Course">
    <div class="mx-auto w-full max-w-3xl">
        <h1 class="mb-6 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Edit Course</h1>

        @if ($errors->any())
            <div class="mb-5 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                <strong>Please correct the following errors:</strong>
            </div>
        @endif

        <form class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6" method="POST" action="{{ route('courses.update', $course) }}">
            @csrf
            @method('PUT')
            @include('course._form', ['course' => $course])
            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto"
                >Save Changes</button>
                <a
                    class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto"
                    href="{{ route('courses.index') }}"
                >Back to Courses</a>
            </div>
        </form>
    </div>
</x-layouts.app>
