@props(['title', 'intro' => null])

<section class="page-hero">
    <div class="fx-aurora pointer-events-none" aria-hidden="true"></div>
    <div class="fx-orbs pointer-events-none" aria-hidden="true">
        <span></span>
        <span></span>
        <span></span>
    </div>
    <div class="fx-dust pointer-events-none" aria-hidden="true"></div>

    <div class="relative z-10 mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-12">
        @isset($breadcrumb)
            <nav aria-label="Ruta de navegación" class="text-sm text-sky/80">
                {{ $breadcrumb }}
            </nav>
        @endisset

        <div class="mt-4 max-w-3xl">
            <h1 class="font-display text-3xl font-bold leading-tight text-white sm:text-4xl">{{ $title }}</h1>

            @if ($intro)
                <p class="mt-3 text-base leading-relaxed text-sky">{{ $intro }}</p>
            @endif

            {{ $slot }}
        </div>
    </div>
</section>
