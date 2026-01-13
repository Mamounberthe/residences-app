@props(['messages'])

@if ($messages && count($messages) > 0)
    <div class="mt-2">
        @foreach ($messages as $message)
            <p class="text-sm text-red-600">{{ $message }}</p>
        @endforeach
    </div>
@endif
