<x-layout>

    <form action="/login" method="POST">
        @csrf
        <h1 class="text-center mt-5">Login Form</h1>
        <div class="flex justify-center items-center">

            <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4">

                <label class="label">Email</label>
                <input type="email" class="input" name="email" placeholder="Email" />
                <x-form.error name="email" />

                <label class="label">Password</label>
                <input type="password" class="input" name="password" placeholder="Password" />
                <x-form.error name="password" />

                <button type="submit" class="btn btn-neutral mt-4">Login</button>
            </fieldset>
        </div>
    </form>
</x-layout>
