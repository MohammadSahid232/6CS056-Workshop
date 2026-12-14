<nav class="bg-gray-900 text-white px-4 py-4">

    <div class="max-w-7xl mx-auto flex flex-col md:flex-row
                items-center justify-between gap-4">

        <a href="{{ url('/') }}" class="text-xl font-bold">
            Training Institute
        </a>

        <div class="flex flex-col md:flex-row flex-wrap
                    items-center gap-3">

            @auth

                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">
                    Students
                </a>

                <strong class="text-gray-300 break-all">
                    Logged in as {{ auth()->user()->name }}
                </strong>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="px-3 py-2 rounded-md
                                   hover:bg-gray-700 cursor-pointer">
                        Log Out
                    </button>

                </form>

            @endauth

            @guest

                <a href="{{ route('register') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('register') ? 'bg-gray-700' : '' }}">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('login') ? 'bg-gray-700' : '' }}">
                    Login
                </a>

            @endguest

        </div>

    </div>

</nav>