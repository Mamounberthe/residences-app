@props(['header', 'footer'])

<div class="min-h-screen bg-gray-100">
    @if (isset($header))
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endif

    <main>
        {{ $slot }}
    </main>

    @if (isset($footer))
        <footer class="bg-white shadow mt-auto">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $footer }}
            </div>
        </footer>
    @endif
</div>
