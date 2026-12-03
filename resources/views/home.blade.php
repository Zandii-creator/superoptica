<x-layout :settings="$settings" :title="$title" :description="$description" :canonical="$canonical" :json-ld="$jsonLd">
    <section class="page-hero page-hero--home">
        <div class="fx-aurora pointer-events-none" aria-hidden="true"></div>
        <div class="fx-orbs pointer-events-none" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="fx-dust pointer-events-none" aria-hidden="true"></div>

        <div class="relative z-10 mx-auto grid max-w-6xl grid-cols-1 gap-0 px-0 pb-0 pt-0 lg:grid-cols-[1.15fr_0.85fr] lg:items-center lg:gap-10 lg:px-6 lg:py-24">
            <div>
                <p class="hidden items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-widest text-sky lg:inline-flex">
                    <span aria-hidden="true" class="h-2 w-2 rounded-full bg-sky"></span>
                    Ciego de Ávila, Cuba
                </p>

                <h1 class="sr-only font-display text-3xl font-bold leading-tight text-white sm:text-4xl md:text-5xl lg:not-sr-only lg:mt-5">
                    {{ $settings->heroTitle() }}
                </h1>

                <p class="mt-4 hidden max-w-xl text-base leading-relaxed text-sky sm:text-lg lg:block">
                    {{ $settings->heroSubtitle() }}
                </p>

                <div class="mt-8 hidden flex-wrap gap-3 lg:flex">
                    <a href="{{ route('catalog.index') }}" class="btn-light">
                        Ver el catálogo
                    </a>

                    @if ($settings->whatsapp_number)
                        <a
                            href="{{ \App\Support\WhatsApp::link('Hola, quiero información sobre los espejuelos.') }}"
                            class="btn-ghost"
                            rel="noopener"
                            target="_blank"
                        >
                            Consultar por WhatsApp
                        </a>
                    @endif
                </div>

                <p class="mt-5 hidden text-sm text-sky/80 lg:block">{{ $settings->currency_notice }}</p>
            </div>

            <div class="relative lg:hidden" data-hero-carousel>
                <div class="pointer-events-none absolute inset-x-0 top-4 z-10 flex gap-2 px-5" aria-hidden="true">
                    <span class="h-0.5 flex-1 overflow-hidden rounded-full bg-white/25">
                        <span class="block h-full w-full rounded-full bg-white" data-hero-carousel-bar></span>
                    </span>
                    <span class="h-0.5 flex-1 overflow-hidden rounded-full bg-white/25">
                        <span class="block h-full w-full rounded-full bg-white" data-hero-carousel-bar></span>
                    </span>
                </div>

                <div
                    class="flex snap-x snap-mandatory gap-3 overflow-x-auto overscroll-x-contain [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
                    data-hero-carousel-track
                    role="group"
                    aria-roledescription="carrusel"
                    aria-label="Accesos destacados de la óptica"
                >
                    <article
                        class="flex shrink-0 basis-full snap-center select-none flex-col px-5 pb-10 pt-10"
                        data-hero-carousel-panel
                        role="group"
                        aria-roledescription="diapositiva"
                        aria-label="1 de 2"
                    >
                        <h2 class="font-display text-2xl font-bold leading-tight text-white sm:text-3xl">Catálogo</h2>

                        <p class="mt-2 text-sm leading-relaxed text-sky sm:text-base">Espejuelos, monturas, lentes de contacto y líquidos disponibles en nuestra tienda de Ciego de Ávila. Filtra por marca, tipo o material para encontrar el modelo que buscas.</p>

                        <div class="mt-auto flex justify-center pt-6">
                            <a href="{{ route('catalog.index') }}" class="btn-light">Ver el catálogo</a>
                        </div>
                    </article>

                    <article
                        class="flex shrink-0 basis-full snap-center select-none flex-col px-5 pb-10 pt-10"
                        data-hero-carousel-panel
                        role="group"
                        aria-roledescription="diapositiva"
                        aria-label="2 de 2"
                    >
                        <h2 class="font-display text-2xl font-bold leading-tight text-white sm:text-3xl">Visítanos en Ciego de Ávila</h2>

                        <p class="mt-2 text-sm leading-relaxed text-sky sm:text-base">Estamos en el centro de la ciudad. Puedes venir a probarte las monturas, consultar por un servicio o escribirnos antes de pasar.</p>

                        <div class="mt-auto flex justify-center pt-6">
                            @if ($settings->whatsapp_number)
                                <a
                                    href="{{ \App\Support\WhatsApp::link('Hola, quiero información sobre los espejuelos.') }}"
                                    class="btn-light"
                                    rel="noopener"
                                    target="_blank"
                                >
                                    Consultar por WhatsApp
                                </a>
                            @else
                                <a href="{{ route('store.index') }}" class="btn-light">
                                    Ver horarios y cómo llegar
                                </a>
                            @endif
                        </div>
                    </article>
                </div>
            </div>

            <div class="relative mx-auto hidden w-full max-w-sm lg:block">
                <div class="absolute inset-6 rounded-full bg-azure/30 blur-3xl" aria-hidden="true"></div>

                <div class="relative grid aspect-square place-items-center rounded-[2rem] border border-white/15 bg-white/5 shadow-2xl shadow-abyss/60 backdrop-blur-sm">
                    <div class="seal-ring rounded-[1.75rem] p-[3px]">
                        <div class="grid h-40 w-40 place-items-center rounded-[1.6rem] bg-abyss/90 font-display text-4xl font-bold tracking-tight text-white sm:h-48 sm:w-48 sm:text-5xl">
                            20 20
                        </div>
                    </div>
                    <p class="absolute bottom-6 text-xs font-semibold uppercase tracking-[0.3em] text-sky">
                        Visión de futuro
                    </p>
                </div>
            </div>
        </div>
    </section>

    @if ($featured->isNotEmpty())
        <section class="mx-auto max-w-6xl px-4 py-14 sm:px-6" aria-labelledby="destacados">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 id="destacados" class="font-display text-2xl font-bold text-navy sm:text-3xl">
                        Modelos destacados
                    </h2>
                    <p class="mt-2 text-slate-600">Una muestra de lo que puedes encontrar en la tienda.</p>
                </div>

                <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-brand underline-offset-4 hover:underline">
                    Ver todos los modelos
                </a>
            </div>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featured as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <p class="mt-6 text-sm text-slate-500">{{ $settings->currency_notice }}</p>
        </section>
    @endif

    @if ($services->isNotEmpty())
        <section id="servicios" class="frame band">
            <div class="relative z-10 mx-auto max-w-6xl px-4 py-16 sm:px-6">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h2 class="font-display text-2xl font-bold text-white sm:text-3xl">Servicios</h2>
                        <p class="mt-2 max-w-2xl text-sky">
                            Te acompañamos antes, durante y después de elegir tus espejuelos.
                        </p>
                    </div>

                    <a
                        href="{{ route('services.index') }}"
                        class="text-sm font-semibold text-sky underline-offset-4 hover:text-white hover:underline"
                    >
                        Ver todos los servicios
                    </a>
                </div>

                <ul class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($services as $service)
                        <li class="surface p-6">
                            <span
                                aria-hidden="true"
                                class="grid h-10 w-10 place-items-center rounded-xl bg-brand-soft font-display text-sm font-bold text-brand-dark"
                            >
                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <h3 class="mt-4 font-display text-lg font-semibold text-navy">{{ $service->name }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $service->description }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    <section id="tienda" class="bg-mist">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
            <div class="grid gap-8 rounded-3xl border border-line bg-surface p-6 sm:p-10 md:grid-cols-2">
                <div>
                    <h2 class="font-display text-2xl font-bold text-navy sm:text-3xl">Visítanos en Ciego de Ávila</h2>

                    @if ($settings->fullAddress())
                        <p class="mt-3 text-base leading-relaxed text-slate-600">{{ $settings->fullAddress() }}</p>
                    @endif

                    @if ($settings->map_url)
                        <a
                            href="{{ $settings->map_url }}"
                            class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand underline-offset-4 hover:underline"
                            rel="noopener"
                            target="_blank"
                        >
                            Abrir la ubicación en el mapa
                        </a>
                    @endif

                    <p class="mt-4">
                        <a
                            href="{{ route('store.index') }}"
                            class="text-sm font-semibold text-brand underline-offset-4 hover:underline"
                        >
                            Ver horarios y cómo llegar
                        </a>
                    </p>
                </div>

                <div>
                    <h3 class="font-display text-sm font-semibold uppercase tracking-widest text-slate-500">Horario</h3>
                    <dl class="mt-3 space-y-1.5 text-sm">
                        @foreach ($settings->weeklyHours() as $day)
                            <div class="flex justify-between gap-4 border-b border-line pb-1.5">
                                <dt class="text-slate-600">{{ $day['day'] }}</dt>
                                <dd class="{{ $day['hours'] ? 'font-medium text-navy' : 'text-slate-500' }}">
                                    {{ $day['hours'] ?? 'Cerrado' }}
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>
    </section>
</x-layout>
