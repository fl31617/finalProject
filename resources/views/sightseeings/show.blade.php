<x-layout>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <section class="md:col-span-3">
            <div class="rounded-lg shadow-md bg-white p-3 border border-gray-200">
                <div class="flex justify-between items-center">
                    <a
                        class="block p-4 transition"
                        style="color: #216621;"
                        onmouseover="this.style.color='#1a4f1a'" onmouseout="this.style.color='#216621'"
                        href="{{ route('sightseeings.index') }}"
                    >
                        <i class="fa fa-arrow-alt-circle-left"></i>
                        Back To Listings
                    </a>

                    <div class="flex space-x-3 ml-4">
                        <a
                            href="{{ route('sightseeings.edit', $sightseeing) }}"
                            class="px-4 py-2 text-white font-semibold rounded shadow-sm"
                            style="background-color: #216621;"
                            onmouseover="this.style.backgroundColor='#1a4f1a'"
                            onmouseout="this.style.backgroundColor='#216621'"
                        >
                            Edit
                        </a>

                        <!-- Delete Form -->
                        <form method="POST" action="{{ route('sightseeings.destroy', $sightseeing) }}">
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded"
                                onclick="return confirm('Are you sure you want to delete this sightseeing place?')"
                            >
                                Delete
                            </button>
                        </form>
                        <!-- End Delete Form -->
                    </div>
                </div>

                <div class="p-4">
                    <h2 class="text-xl font-semibold text-gray-800">
                        {{ $sightseeing->title }}
                    </h2>

                    <p class="text-gray-600 text-lg mt-2">
                        {{ $sightseeing->description }}
                    </p>

                    <ul class="my-4 bg-gray-50 p-4 rounded border border-gray-200">
                        <li class="mb-2 text-gray-700">
                            <strong class="text-gray-900">Organizer:</strong>
                            {{ $sightseeing->organizer_name }}
                        </li>

                        <li class="mb-2 text-gray-700">
                            <strong class="text-gray-900">Category:</strong>
                            {{ $sightseeing->category }}
                        </li>

                        <li class="mb-2 text-gray-700">
                            <strong class="text-gray-900">Entry Fee:</strong>
                            {{ $sightseeing->entry_fee ? 'Yes (Paid)' : 'No (Free)' }}
                        </li>

                        <li class="mb-2 text-gray-700">
                            <strong class="text-gray-900">Duration:</strong>
                            {{ $sightseeing->duration_hours }} hour(s)
                        </li>

                        <li class="mb-2 text-gray-700">
                            <strong class="text-gray-900">Best Season:</strong>
                            {{ $sightseeing->best_season }}
                        </li>

                        <li class="mb-2 text-gray-700">
                            <strong class="text-gray-900">Location:</strong>
                            {{ $sightseeing->location ?? 'N/A' }}
                        </li>
                    </ul>
                </div>
            </div>

            <div class="container mx-auto p-4">
                <h2 class="text-xl font-semibold mb-4 text-gray-800">
                    Visit Information
                </h2>

                <div class="rounded-lg shadow-md bg-white p-4 border border-gray-200">
                    <p class="text-gray-600">
                        For more information or to book a visit, please contact the organizer using the email provided below.
                    </p>
                </div>
            </div>
        </section>
    </div>
</x-layout>
