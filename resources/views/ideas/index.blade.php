<x-layout>

    <!-- Your Ideas -->
    @if ($ideas->count())

        <div class="mt-8 bg-blue-300 rounded-lg shadow-lg p-6">

            <h2 class="text-xl font-bold text-black mb-4">
                Your Ideas
            </h2>

            <ul class="ml-15 space-y-3 grid grid-cols-3 gap-x-4">
                @foreach ($ideas as $idea)
                    <x-idea-card href="/ideas/{{ $idea->id }}">
                        {{ $idea->description }}
                    </x-idea-card>
                @endforeach
            </ul>

        </div>
    @else
    @endif
    <p class="mt-6 ml-6">No idea is yet!!<a href="ideas/create">Create a new one</a></p>
    </div>
    </div>
</x-layout>
