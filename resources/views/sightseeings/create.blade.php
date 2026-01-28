<x-layout>
    <div class="bg-white mx-auto p-8 rounded-lg shadow-md w-full md:max-w-3xl">
        <h2 class="text-4xl text-center font-bold mb-4">Create Sightseeing Listing</h2>

        <form action="/sightseeings" method="POST">
            @csrf

            {{-- Sightseeing Info --}}
            <div class="mb-4">
                <label class="block text-gray-700">Sightseeing Title</label>
                <input type="text" name="title" class="w-full px-4 py-2 border rounded" />
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Description</label>
                <textarea name="description" rows="7"
                          class="w-full px-4 py-2 border rounded"></textarea>
            </div>

            {{-- Category --}}
            <div class="mb-4">
                <label class="block text-gray-700" for="category">Category</label>
                <select
                    id="category"
                    name="category"
                    class="w-full px-4 py-2 border rounded focus:outline-none"
                >
                    <option value="Nature">Nature</option>
                    <option value="Wildlife">Wildlife</option>
                    <option value="Historical">Historical</option>
                    <option value="Adventure">Adventure</option>
                    <option value="Beach">Beach</option>
                    <option value="Mountain">Mountain</option>
                    <option value="Cultural">Cultural</option>
                </select>
            </div>

            {{-- Best Season --}}
            <div class="mb-4">
                <label class="block text-gray-700" for="best_season">Best Season to Visit</label>
                <select
                    id="best_season"
                    name="best_season"
                    class="w-full px-4 py-2 border rounded focus:outline-none"
                >
                    <option value="Spring">Spring</option>
                    <option value="Summer">Summer</option>
                    <option value="Fall">Fall</option>
                    <option value="Winter">Winter</option>
                    <option value="All Year">All Year</option>
                </select>
            </div>

            {{-- Entry Fee --}}
            <div class="mb-4">
                <label class="block text-gray-700">Entry Fee Required</label>
                <select name="entry_fee"
                        class="w-full px-4 py-2 border rounded">
                    <option value="1">Yes</option>
                    <option value="0">No (Free)</option>
                </select>
            </div>

            {{-- Duration --}}
            <div class="mb-4">
                <label class="block text-gray-700">Duration (hours)</label>
                <input type="number" name="duration_hours" min="1"
                       class="w-full px-4 py-2 border rounded" />
            </div>

            {{-- Location --}}
            <div class="mb-4">
                <label class="block text-gray-700">Location (City, Country)</label>
                <input type="text" name="location"
                       class="w-full px-4 py-2 border rounded" />
            </div>

            {{-- Organizer Info --}}
            <div class="mb-4">
                <label class="block text-gray-700">Organizer Name</label>
                <input type="text" name="organizer_name"
                       class="w-full px-4 py-2 border rounded" />
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Contact Email</label>
                <input type="email" name="contact_email"
                       class="w-full px-4 py-2 border rounded" />
            </div>

            <button type="submit"
                    class="w-full text-white px-4 py-2 rounded"
                    style="background-color: #216621;"
                    onmouseover="this.style.backgroundColor='#1a4f1a'"
                    onmouseout="this.style.backgroundColor='#216621'">
                Save
            </button>
        </form>

    </div>
</x-layout>
