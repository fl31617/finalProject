<x-layout>
    <div
        class="bg-white rounded-lg shadow-md w-full md:max-w-xl mx-auto mt-12 p-8 py-12 border border-gray-200"
    >
        <h2 class="text-4xl text-center font-bold mb-4 text-gray-800">
            Register
        </h2>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            {{-- Name --}}
            <div class="mb-4">
                <input
                    id="name"
                    name="name"
                    type="text"
                    placeholder="Full name"
                    value="{{ old('name') }}"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-green-600"
                />
                @error('name')
                <p class="text-green-800 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <input
                    id="email"
                    name="email"
                    type="email"
                    placeholder="Email address"
                    value="{{ old('email') }}"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-green-600"
                />
                @error('email')
                <p class="text-green-800 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Password"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-green-600"
                />
                @error('password')
                <p class="text-green-800 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password Confirmation --}}
            <div class="mb-6">
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    placeholder="Confirm Password"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-green-600"
                />
            </div>

            <button
                type="submit"
                class="w-full text-white px-4 py-2 rounded focus:outline-none transition"
                style="background-color: #216621;"
                onmouseover="this.style.backgroundColor='#1a4f1a'"
                onmouseout="this.style.backgroundColor='#216621'"
            >
                Register
            </button>

            <p class="mt-4 text-gray-500 text-center">
                Already have an account?
                <a
                    class="text-green-800 hover:text-green-800 font-medium"
                    href="{{ route('login') }}"
                >
                    Login
                </a>
            </p>
        </form>
    </div>
</x-layout>
