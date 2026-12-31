<nav class="bg-gray-900 text-white shadow-sm" aria-label="Primary navigation">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a class="text-lg font-bold tracking-wide text-white" href="{{ route('students.index') }}">Training Institute</a>
        <div class="flex w-full flex-wrap items-center gap-1 md:w-auto">
            @auth
                <a
                    class="{{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                    href="{{ route('students.index') }}"
                >Students</a>
                <a
                    class="{{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                    href="{{ route('courses.index') }}"
                >Courses</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 transition hover:bg-gray-800 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                    >Log Out</button>
                </form>
            @endauth
            @guest
                <a
                    class="{{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                    href="{{ route('register') }}"
                >Register</a>
                <a
                    class="{{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                    href="{{ route('login') }}"
                >Login</a>
            @endguest
        </div>
    </div>
</nav>
