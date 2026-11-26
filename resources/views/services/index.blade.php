<x-layout
    :settings="$settings"
    :title="$title"
    :description="$description"
    :canonical="$canonical"
>
    <x-page-hero
        title="Servicios"
        intro="Te acompañamos antes, durante y después de elegir tus espejuelos. Estos son los servicios que ofrecemos en la tienda de Ciego de Ávila."
    >
        <x-slot:breadcrumb>
            <a href="{{ route('home') }}" class="underline-offset-4 hover:text-white hover:underline">Inicio</a>
            <span aria-hidden="true"> / </span>
            <span aria-current="page" class="text-white">Servicios</span>
        </x-slot:breadcrumb>
    </x-page-hero>

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">

        @if ($services->isEmpty())
            <div class="mt-10 rounded-2xl border border-dashed border-line bg-mist p-8 text-center">
                <h2 class="font-display text-xl font-semibold text-navy">Todavía no hay servicios publicados</h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">
                    Estamos actualizando esta sección. Escríbenos y te contamos cómo podemos ayudarte.
                </p>

                @if ($settings->whatsapp_number)
                    <a
                        href="{{ \App\Support\WhatsApp::link('Hola, quiero información sobre los servicios de la óptica.') }}"
                        class="mt-5 inline-flex items-center justify-center rounded-xl bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-dark"
                        rel="noopener"
                        target="_blank"
                    >
                        Consultar por WhatsApp
                    </a>
                @endif
            </div>
        @else
            <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <li class="surface flex flex-col p-6">
                        <span class="grid h-11 w-11 place-items-center rounded-xl bg-brand-soft text-brand">
                            <x-service-icon :name="$service->icon" />
                        </span>

                        <h2 class="mt-4 font-display text-lg font-semibold text-navy">{{ $service->name }}</h2>

                        <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-600">{{ $service->description }}</p>

                        @if ($settings->whatsapp_number)
                            <a
                                href="{{ \App\Support\WhatsApp::serviceLink($service) }}"
                                class="btn-outline mt-5 text-sm"
                                rel="noopener"
                                target="_blank"
                            >
                                Consultar por WhatsApp
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif

        <section class="frame mt-12 rounded-3xl p-6 sm:p-10">
            <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
                <div class="max-w-xl">
                    <h2 class="font-display text-2xl font-bold text-white">¿Buscas un modelo concreto?</h2>
                    <p class="mt-2 text-sm leading-relaxed text-sky">
                        Revisa el catálogo o visítanos en la tienda. La compra se concreta en persona o por WhatsApp.
                    </p>
                </div>

                <a href="{{ route('catalog.index') }}" class="btn-light">
                    Ver el catálogo
                </a>
            </div>
        </section>
    </div>
</x-layout>
