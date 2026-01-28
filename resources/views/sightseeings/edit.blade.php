<x-layout>
    <div class="bg-white mx-auto p-8 rounded-lg shadow-md w-full md:max-w-3xl border border-gray-200">
        <h2 class="text-4xl text-center font-bold mb-4 text-gray-800">Edit Sightseeing Listing</h2>

        <form method="POST" action="{{ route('sightseeings.update', $sightseeing->id) }}">
            @csrf
            @method('PUT')

            <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">
                Sightseeing Info
            </h2>

            {{-- Title --}}
            <div class="mb-4">
                <label class="block text-gray-700 mb-1" for="title">Sightseeing Title</label>
                <input
                    id="title"
                    type="text"
                    name="title"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-green-600"
                    value="{{ old('title', $sightseeing->title) }}"
                />
                @error('title')
                <p class="text-green-700 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div class="mb-4">
                <label class="block text-gray-700 mb-1" for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="6"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-green-600"
                >{{ old('description', $sightseeing->description) }}</textarea>
                @error('description')
                <p class="text-green-700 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Category --}}
            <div class="mb-4">
                <label class="block text-gray-700 mb-1" for="category">Category</label>
                <select
                    id="category"
                    name="category"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-green-600"
                >
                    @php $category = old('category', $sightseeing->category); @endphp
                    <option value="Nature" {{ $category === 'Nature' ? 'selected' : '' }}>Nature</option>
                    <option value="Wildlife" {{ $category === 'Wildlife' ? 'selected' : '' }}>Wildlife</option>
                    <option value="Historical" {{ $category === 'Historical' ? 'selected' : '' }}>Historical</option>
                    <option value="Adventure" {{ $category === 'Adventure' ? 'selected' : '' }}>Adventure</option>
                    <option value="Beach" {{ $category === 'Beach' ? 'selected' : '' }}>Beach</option>
                    <option value="Mountain" {{ $category === 'Mountain' ? 'selected' : '' }}>Mountain</option>
                    <option value="Cultural" {{ $category === 'Cultural' ? 'selected' : '' }}>Cultural</option>
                </select>
                @error('category')
                <p class="text-green-700 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Best Season --}}
            <div class="mb-4">
                <label class="block text-gray-700 mb-1" for="best_season">Best Season</label>
                <select
                    id="best_season"
                    name="best_season"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-green-600"
                >
                    @php $season = old('best_season', $sightseeing->best_season); @endphp
                    <option value="Spring" {{ $season === 'Spring' ? 'selected' : '' }}>Spring</option>
                    <option value="Summer" {{ $season === 'Summer' ? 'selected' : '' }}>Summer</option>
                    <option value="Fall" {{ $season === 'Fall' ? 'selected' : '' }}>Fall</option>
                    <option value="Winter" {{ $season === 'Winter' ? 'selected' : '' }}>Winter</option>
                    <option value="All Year" {{ $season === 'All Year' ? 'selected' : '' }}>All Year</option>
                </select>
                @error('best_season')
                <p class="text-green-700 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Entry Fee --}}
            <div class="mb-4">
                <label class="block text-gray-700 mb-1" for="entry_fee">Entry Fee Required</label>
                <select
                    id="entry_fee"
                    name="entry_fee"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-green-600"
                >
                    @php $fee = (string) old('entry_fee', (int) $sightseeing->entry_fee); @endphp
                    <option value="1" {{ $fee === '1' ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ $fee === '0' ? 'selected' : '' }}>No (Free)</option>
                </select>
                @error('entry_fee')
                <p class="text-green-700 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Duration --}}
            <div class="mb-4">
                <label class="block text-gray-700 mb-1" for="duration_hours">Duration (hours)</label>
                <input
                    id="duration_hours"
                    type="number"
                    name="duration_hours"
                    min="1"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-green-600"
                    value="{{ old('duration_hours', $sightseeing->duration_hours) }}"
                />
                @error('duration_hours')
                <p class="text-green-700 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">
                Location & Contact Info
            </h2>

            {{-- Location --}}
            <div class="mb-4">
                <label class="block text-gray-700 mb-1" for="location">Location (City, Country)</label>
                <input
                    id="location"
                    type="text"
                    name="location"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-green-600"
                    value="{{ old('location', $sightseeing->location) }}"
                />
                @error('location')
                <p class="text-green-700 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Organizer Name --}}
            <div class="mb-4">
                <label class="block text-gray-700 mb-1" for="organizer_name">Organizer Name</label>
                <input
                    id="organizer_name"
                    type="text"
                    name="organizer_name"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-green-600"
                    value="{{ old('organizer_name', $sightseeing->organizer_name) }}"
                />
                @error('organizer_name')
                <p class="text-green-700 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Contact Email --}}
            <div class="mb-6">
                <label class="block text-gray-700 mb-1" for="contact_email">Contact Email</label>
                <input
                    id="contact_email"
                    type="email"
                    name="contact_email"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-green-600"
                    value="{{ old('contact_email', $sightseeing->contact_email) }}"
                />
                @error('contact_email')
                <p class="text-green-700 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full text-white px-4 py-2 my-3 rounded focus:outline-none"
                style="background-color: #216621;"
                onmouseover="this.style.backgroundColor='#1a4f1a'"
                onmouseout="this.style.backgroundColor='#216621'"
            >
                Save
            </button>
        </form>
    </div>
</x-layout>
