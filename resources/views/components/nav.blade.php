<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Ideas' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> --}}

</head>

<body class="">
    <div class="navbar bg-blue-200 shadow-sm">
        <div class="navbar-start">

            <a class="btn btn-ghost text-xl">Idea</a>
        </div>
        <div class="navbar-center lg:flex">
            <ul class="menu menu-horizontal px-1">
                <li><a href="/ideas">Home</a></li>

                <li><a href="/ideas/create">New Idea</a></li>


                @can('view-admin')
                    <li><a href="/admin">Admin</a></li>
                @endcan

            </ul>
        </div>
        <div class="navbar-end">



            @auth
                <form method="POST" action="/logout">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-secondary">
                        Log out
                    </button>
                </form>
            @else
                <div class="space-x-2">
                    <a href="/register" class="btn btn-secondary">Register</a>
                    <a href="/login" class="btn btn-secondary">Login</a>
                </div>
            @endauth

        </div>
    </div>
    <main>
        {{ $slot }}
    </main>

</body>

</html>
