@props(['name'])

@if ($errors->has($name))
    <p class="text-red-500 mt-2 text-sm">
        {{ $errors->first($name) }}
    </p>
@endif
