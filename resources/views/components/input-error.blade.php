@props(['field'])

@error($field)
    <p class="text-red-600 text-sm">{{ $message }}</p>
@enderror
