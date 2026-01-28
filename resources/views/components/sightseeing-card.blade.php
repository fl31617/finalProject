@props(['sightseeing'])

<div class="rounded-lg shadow-md bg-white p-4 flex flex-col justify-between">

    <!-- Header -->
    <div>
        <h2 class="text-xl font-semibold text-gray-800">
            {{ $sightseeing->title }}
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            {{ $sightseeing->organizer_name }}
            @if($sightseeing->location)
                • {{ $sightseeing->location }}
            @endif
        </p>

        <!-- Badges -->
        <div class="mt-3 flex flex-wrap gap-2">
            <span class="text-xs bg-blue-200 text-blue-700 rounded-full px-2 py-1">
                {{ $sightseeing->category }}
            </span>

            @if($sightseeing->entry_fee)
                <span class="text-xs bg-yellow-500 text-white rounded-full px-2 py-1">
                    Paid Entry
                </span>
            @else
                <span class="text-xs bg-green-500 text-white font-bold rounded-full px-3 py-1.5 shadow-sm">
                    FREE ENTRY
                </span>
            @endif

            @if($sightseeing->duration_hours)
                <span class="text-xs bg-purple-100 text-purple-700 rounded-full px-2 py-1">
                    {{ $sightseeing->duration_hours }} hours
                </span>
            @endif

            <span class="text-xs bg-orange-100 text-orange-700 rounded-full px-2 py-1">
                {{ $sightseeing->best_season }}
            </span>
        </div>

        <!-- Description -->
        <p class="text-gray-700 mt-4">
            {{ \Illuminate\Support\Str::limit($sightseeing->description, 120) }}
        </p>

        <!-- Info box -->
        <ul class="mt-4 bg-gray-100 p-4 rounded text-sm text-gray-700">
            <li class="mb-2">
                <strong>Organizer:</strong> {{ $sightseeing->organizer_name }}
            </li>
            <li class="mb-2">
                <strong>Location:</strong> {{ $sightseeing->location ?? 'Not specified' }}
            </li>
            <li>
                <strong>Contact:</strong> {{ $sightseeing->contact_email }}
            </li>
        </ul>
    </div>

    <!-- Footer link -->
    <div class="mt-4">
        <a href="{{ route('sightseeings.show', $sightseeing) }}"
           class="font-medium hover:underline"
           style="color: #216621;"
           onmouseover="this.style.color='#1a4f1a'" onmouseout="this.style.color='#216621'">
            View Details →
        </a>
    </div>
</div>
