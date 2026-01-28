<x-layout>
    <x-slot:pageTitle>All Sightseeing Places</x-slot:pageTitle>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        @forelse($sightseeings as $sightseeing)
            <x-sightseeing-card :sightseeing="$sightseeing" />
        @empty
            <p>No sightseeing places found</p>
        @endforelse
    </div>
</x-layout>
