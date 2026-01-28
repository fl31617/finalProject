<x-layout>


    <section class="max-w-4xl mx-auto text-center mb-12">
        <h1 class="text-4xl font-bold mb-4">About Us</h1>

        <p class="text-gray-600 leading-relaxed">
            Nature Explorer is a platform designed to connect travelers and nature enthusiasts
            with amazing sightseeing places, wildlife experiences, and natural wonders around the world.
            <br><br>
            Everyone can use the platform. After registering and logging in, users
            can post sightseeing opportunities and browse available places to visit.
            <br><br>
            Our mission is to help people discover beautiful places in nature, learn about wildlife,
            and explore historical and cultural sites around the globe.
        </p>
    </section>

    {{-- RECENT SIGHTSEEING PLACES --}}
    <section>
        <h2 class="text-center text-3xl mb-4 font-bold border border-gray-300 p-3">
            Recent Sightseeing Places
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            @forelse($sightseeings as $sightseeing)
                <x-sightseeing-card :sightseeing="$sightseeing" />
            @empty
                <p class="col-span-3 text-center text-gray-500">
                    No sightseeing places found
                </p>
            @endforelse
        </div>

        <a href="{{ route('sightseeings.index') }}" class="block text-xl text-center">
            <i class="fa fa-arrow-alt-circle-right"></i> Show All Sightseeing Places
        </a>
    </section>

    <x-bottom-banner />

</x-layout>
