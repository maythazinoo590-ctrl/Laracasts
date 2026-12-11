
<x-layout>
    <div class="min-h-screen bg-gray-900 py-10">

        <div class="max-w-2xl mx-auto px-6">

            <!-- New Idea Form -->
            <div class="bg-gray-800 rounded-lg shadow-lg p-6">

                <h1 class="text-2xl font-bold text-white mb-6">
                    Create a  New Idea
                </h1>

                <form action="/ideas" method="POST">
                    @csrf

                    <div>
                        <label for="description"
                            class="block text-sm font-medium text-white">
                            New Idea
                        </label>

                        <div class="mt-2">
                            <textarea
                                id="description"
                                name="description"
                                rows="5"
                                placeholder="Write your idea here..."
                                class="block w-full rounded-md bg-gray-700 border border-gray-600 px-3 py-2 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                        </div>
                        <x-form.error name='description'/>
                        <p class="mt-3 text-sm text-gray-400">
                            Have an idea you want to save for later?
                        </p>
                    </div>

                    <div class="mt-6">
                        <button type="submit"
                            class="rounded-md bg-indigo-500 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
                            Save Idea
                        </button>
                    </div>

                </form>
            </div>

            
    </div>
</x-layout>
