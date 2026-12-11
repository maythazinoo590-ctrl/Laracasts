
<x-layout>
    <div class="min-h-screen bg-white py-10">

        <div class="max-w-2xl mx-auto px-6">

            <!-- New Idea Form -->
            <div class="bg-blue-300 rounded-lg shadow-lg p-6">

                <h1 class="text-2xl font-bold text-black mb-6">
             Edit
                </h1>

             <form action="/ideas/{{ $ideas->id }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="description"
                            class="block text-sm font-medium text-black">
                            New Idea
                        </label>

                        <div class="mt-2">
                            <textarea
                                id="description"
                                name="description"
                                rows="5"
                                placeholder="Write your idea here..."
                                class="block w-full rounded-md bg-white  border border-gray-600 px-3 py-2 text-black placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500">{{$ideas->description}}</textarea>

                                <x-form.error name='description'/>
                                    
                              
                        </div>

                 
                       
                    </div>

                    <div class="mt-6">
                        <button type="submit"
                            class="rounded-md bg-indigo-500 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
                          Update
                        </button>

                              <button type="submit" form="delete-idea-form"
                            class="rounded-md bg-red-500 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
                          Delete
                        </button>
                    </div>

                </form>

                <form id="delete-idea-form" method="POST" action="/ideas/{{ $ideas->id }}">
                    @csrf
                @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</x-layout>

