<x-layout>

    <form action="/register" method="POST">
        @csrf
        <h1 class="text-center mt-5">Register Form</h1>
        <div class="flex justify-center items-center">

            <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4">

                <label class="label">Name</label>
                <input type="name" class="input" name="name" placeholder="Name" required />

                <label class="label">Email</label>
                <input type="email" class="input" name="email" placeholder="Email" required />

                <label class="label">Password</label>
                <input type="password" class="input" name="password" placeholder="Password" required />

                <button type="submit" class="btn btn-neutral mt-4">Register</button>
            </fieldset>
        </div>
    </form>
</x-layout>
