<header class="bg-gray-100 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <h1 class="text-2xl font-extrabold tracking-tight">
                <a href="{{ url('/') }}" style="color: #216621;" class="hover:opacity-80 transition font-bold">
                    Nature Explorer
                </a>
            </h1>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex items-center gap-6 text-gray-700 font-medium">
                <a href="{{ url('/') }}" class="transition" style="color: inherit;" onmouseover="this.style.color='#216621'" onmouseout="this.style.color='inherit'">About us</a>
                <a href="{{ url('/sightseeings') }}" class="transition" style="color: inherit;" onmouseover="this.style.color='#216621'" onmouseout="this.style.color='inherit'">All Sightseeing Places</a>

                @auth




                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-700 transition" onmouseover="this.style.color='#216621'" onmouseout="this.style.color='rgb(55, 65, 81)'">
                            <i class="fa fa-sign-out"></i> Logout
                        </button>
                    </form>

                    <a href="{{ url('/sightseeings/create') }}"
                       class="px-4 py-2 rounded-lg text-white font-bold shadow-md transition flex items-center gap-2"
                       style="background-color: #216621;"
                       onmouseover="this.style.backgroundColor='#1a4f1a'"
                       onmouseout="this.style.backgroundColor='#216621'">
                        <i class="fa fa-edit"></i> Add Sightseeing Place
                    </a>
                @else
                    <a href="{{ url('/login') }}" class="transition" style="color: inherit;" onmouseover="this.style.color='#216621'" onmouseout="this.style.color='inherit'">Login</a>

                    <a href="{{ url('/register') }}"
                       class="px-4 py-2 rounded-lg bg-gray-800 text-white hover:bg-gray-700 transition">
                        Register
                    </a>
                @endauth
            </nav>

            <!-- Mobile Hamburger -->
            <button id="hamburger"
                    class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg
                           text-gray-700 hover:bg-gray-200 transition"
                    aria-label="Open menu">
                <i class="fa fa-bars text-xl"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-gray-50 border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col gap-3 text-gray-700 font-medium">
            <a href="{{ url('/') }}" class="transition" style="color: inherit;" onmouseover="this.style.color='#216621'" onmouseout="this.style.color='inherit'">About us</a>
            <a href="{{ url('/sightseeings') }}" class="transition" style="color: inherit;" onmouseover="this.style.color='#216621'" onmouseout="this.style.color='inherit'">All Sightseeing Places</a>

            @auth



                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-left transition" onmouseover="this.style.color='#216621'" onmouseout="this.style.color='inherit'">
                        <i class="fa fa-sign-out"></i> Logout
                    </button>
                </form>

                <a href="{{ url('/sightseeings/create') }}"
                   class="px-4 py-2 rounded-lg text-white font-bold shadow-md text-center transition"
                   style="background-color: #216621;"
                   onmouseover="this.style.backgroundColor='#1a4f1a'"
                   onmouseout="this.style.backgroundColor='#216621'">
                    Add Sightseeing Place
                </a>
            @else
                <a href="{{ url('/login') }}" class="transition" style="color: inherit;" onmouseover="this.style.color='#216621'" onmouseout="this.style.color='inherit'">Login</a>

                <a href="{{ url('/register') }}"
                   class="px-4 py-2 rounded-lg bg-gray-800 text-white text-center hover:bg-gray-700 transition">
                    Register
                </a>
            @endauth
        </div>
    </div>

    <script>
        document.getElementById('hamburger')?.addEventListener('click', () => {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });
    </script>
</header>
