<x-layout>

    <!-- Your Ideas -->
    <div class="flex justify-center">
        <div class="card bg-blue-300 mt-6 p-6 w-100 rounded-md">

            <p class="text-black">
                {{ $ideas->description }}
            </p>

            <div class="mt-6">
                <a href="/ideas/{{ $ideas->id }}/edit"
                    class="rounded-md bg-indigo-500 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
                    Edit
                </a>
            </div>

        </div>
    </div>



</x-layout>
