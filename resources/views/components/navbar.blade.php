<nav class="bg-gray-800 text-white px-4 py-4 shadow-md">
    <div class="max-w-7xl mx-auto flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <a href="{{ url('/') }}"
           class="text-xl font-bold hover:text-blue-300 transition">
            Training Institute
        </a>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-6">

            @guest
                <a href="{{ route('register') }}"
                   class="hover:text-blue-300 transition {{ request()->routeIs('register') ? 'text-blue-300 font-semibold' : '' }}">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="hover:text-blue-300 transition {{ request()->routeIs('login') ? 'text-blue-300 font-semibold' : '' }}">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="hover:text-blue-300 transition {{ request()->routeIs('courses.*') ? 'text-blue-300 font-semibold' : '' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="hover:text-blue-300 transition {{ request()->routeIs('students.*') ? 'text-blue-300 font-semibold' : '' }}">
                    Students
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md transition">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
