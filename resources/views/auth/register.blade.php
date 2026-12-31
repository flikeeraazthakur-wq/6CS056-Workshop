<x-layouts.app title="Register">
    <section class="mx-auto flex min-h-[65vh] w-full max-w-md flex-col justify-center py-8">
        <h1 class="mb-6 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Create your account</h1>

        @if ($errors->any())
            <div class="mb-5 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                <strong>Please correct the following errors:</strong>
            </div>
        @endif

        <form class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-7" method="POST" action="{{ route('register') }}">
            @csrf

            <x-form-input name="name" label="Name" autocomplete="name" />
            <x-form-input name="email" label="Email" type="email" autocomplete="email" />
            <x-form-input name="password" label="Password" type="password" autocomplete="new-password" />
            <x-form-input name="password_confirmation" label="Password Confirmation" type="password" autocomplete="new-password" />

            <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto"
                >Register</button>
                <a
                    class="text-center text-sm font-medium text-blue-700 underline-offset-4 hover:text-blue-900 hover:underline sm:px-2"
                    href="{{ route('login') }}"
                >Already have an account? Login</a>
            </div>
        </form>
    </section>
</x-layouts.app>
