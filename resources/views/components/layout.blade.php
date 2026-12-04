@props([
    'settings',
    'title' => null,
    'description' => null,
    'canonical' => null,
    'jsonLd' => null,
])

@php
    $siteName = $settings->site_name ?: 'Superóptica 20 20';
    $pageTitle = filled($title) ? $title.' | '.$siteName : $siteName;
    $metaDescription = $description ?: $settings->seo_description ?: 'Espejuelos, monturas, lentes de contacto y líquidos en Ciego de Ávila.';
    $canonicalUrl = $canonical ?: url()->current();
    $faviconUrl = $settings->favicon
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($settings->favicon)
        : asset('favicon.svg');
    $faviconType = str_ends_with($faviconUrl, '.svg') ? 'image/svg+xml' : 'image/png';
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#05142a">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="icon" href="{{ $faviconUrl }}" type="{{ $faviconType }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:locale" content="es_CU">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if ($jsonLd)
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
</head>
<body class="flex min-h-screen flex-col bg-surface font-sans text-ink antialiased">
    <a
        href="#contenido"
        class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:font-semibold focus:text-navy"
    >
        Saltar al contenido
    </a>

    <header class="frame sticky top-0 z-40 border-b border-white/10">
        <div class="relative z-10 mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4 py-3 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="seal-ring grid h-11 w-11 shrink-0 place-items-center rounded-xl p-[2px]">
                    <span class="grid h-full w-full place-items-center rounded-[10px] bg-navy font-display text-[0.68rem] font-bold tracking-tight text-white">
                        20 20
                    </span>
                </span>
                <span class="leading-tight">
                    <span class="block font-display text-base font-semibold text-white">{{ $siteName }}</span>
                    @if ($settings->tagline)
                        <span class="block text-xs text-sky/80">{{ $settings->tagline }}</span>
                    @endif
                </span>
                <span class="sr-only">Ir al inicio</span>
            </a>

            <nav aria-label="Navegación principal">
                <ul class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm font-medium">
                    <li>
                        <a
                            href="{{ route('home') }}"
                            @class([
                                'rounded-md py-1 transition hover:text-white',
                                'text-white underline decoration-sky decoration-2 underline-offset-8' => request()->routeIs('home'),
                                'text-sky' => ! request()->routeIs('home'),
                            ])
                        >
                            Inicio
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('catalog.index') }}"
                            @class([
                                'rounded-md py-1 transition hover:text-white',
                                'text-white underline decoration-sky decoration-2 underline-offset-8' => request()->routeIs('catalog.*', 'products.*'),
                                'text-sky' => ! request()->routeIs('catalog.*', 'products.*'),
                            ])
                        >
                            Catálogo
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('services.index') }}"
                            @class([
                                'rounded-md py-1 transition hover:text-white',
                                'text-white underline decoration-sky decoration-2 underline-offset-8' => request()->routeIs('services.*'),
                                'text-sky' => ! request()->routeIs('services.*'),
                            ])
                        >
                            Servicios
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('store.index') }}"
                            @class([
                                'rounded-md py-1 transition hover:text-white',
                                'text-white underline decoration-sky decoration-2 underline-offset-8' => request()->routeIs('store.*'),
                                'text-sky' => ! request()->routeIs('store.*'),
                            ])
                        >
                            Tienda
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main id="contenido" class="flex-1">
        {{ $slot }}
    </main>

    <footer class="mt-16 border-t border-line bg-mist">
        <div class="hairline"></div>

        <div class="mx-auto grid max-w-6xl gap-10 px-4 pt-12 pb-24 sm:px-6 sm:pb-12 md:grid-cols-3">
            <div>
                <p class="font-display text-lg font-semibold text-navy">{{ $siteName }}</p>
                @if ($settings->tagline)
                    <p class="mt-2 text-sm text-slate-600">{{ $settings->tagline }}</p>
                @endif
                <p class="mt-4 text-sm text-slate-600">
                    Espejuelos, monturas, lentes de contacto y líquidos en Ciego de Ávila.
                </p>
            </div>

            <div>
                <h2 class="font-display text-sm font-semibold uppercase tracking-widest text-slate-600">Visítanos</h2>
                @if ($settings->fullAddress())
                    <p class="mt-3 text-sm text-slate-700">{{ $settings->fullAddress() }}</p>
                @endif

                <dl class="mt-3 space-y-1 text-sm text-slate-600">
                    @foreach ($settings->weeklyHours() as $day)
                        <div class="flex justify-between gap-4">
                            <dt>{{ $day['day'] }}</dt>
                            <dd class="{{ $day['hours'] ? 'text-slate-700' : 'text-slate-600' }}">
                                {{ $day['hours'] ?? 'Cerrado' }}
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div>
                <h2 class="font-display text-sm font-semibold uppercase tracking-widest text-slate-600">Contacto</h2>

                <ul class="mt-3 space-y-2 text-sm">
                    @if ($settings->whatsapp_number)
                        <li>
                            <a
                                href="{{ \App\Support\WhatsApp::link('Hola, quiero información sobre los espejuelos.') }}"
                                class="inline-flex items-center gap-2 font-medium text-brand underline-offset-4 hover:underline"
                                rel="noopener"
                                target="_blank"
                            >
                                <x-contact-icon name="whatsapp" />
                                Escríbenos por WhatsApp
                            </a>
                        </li>
                    @endif

                    @if ($settings->phoneUrl())
                        <li>
                            <a href="{{ $settings->phoneUrl() }}" class="inline-flex items-center gap-2 text-slate-700 underline-offset-4 hover:underline">
                                <x-contact-icon name="phone" />
                                {{ $settings->phone_number }}
                            </a>
                        </li>
                    @endif

                    @if ($settings->telegramUrl())
                        <li>
                            <a
                                href="{{ $settings->telegramUrl() }}"
                                class="inline-flex items-center gap-2 text-slate-700 underline-offset-4 hover:underline"
                                rel="noopener"
                                target="_blank"
                            >
                                <x-contact-icon name="telegram" />
                                Telegram
                            </a>
                        </li>
                    @endif

                    @foreach ($settings->socialLinks() as $link)
                        <li>
                            <a
                                href="{{ $link['url'] }}"
                                class="inline-flex items-center gap-2 text-slate-700 underline-offset-4 hover:underline"
                                rel="noopener"
                                target="_blank"
                            >
                                <x-contact-icon :name="$link['icon']" />
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <p class="mt-6 text-xs text-slate-600">{{ $settings->currency_notice }}</p>

                @if ($settings->hasPrivacyNotice())
                    <p class="mt-3 text-xs text-slate-600">
                        <a href="{{ route('privacy.index') }}" class="font-medium text-slate-600 underline-offset-4 hover:underline">
                            Aviso de privacidad
                        </a>
                    </p>
                @endif
            </div>
        </div>
    </footer>

    <x-whatsapp-button :settings="$settings" />
</body>
</html>
