<x-layout
    :settings="$settings"
    :title="$title"
    :description="$description"
    :canonical="$canonical"
>
    <x-page-hero
        title="Aviso de privacidad"
        intro="Información sobre el tratamiento de tus datos por parte de {{ $settings->site_name }}."
    >
        <x-slot:breadcrumb>
            <a href="{{ route('home') }}" class="underline-offset-4 hover:text-white hover:underline">Inicio</a>
            <span aria-hidden="true"> / </span>
            <span aria-current="page" class="text-white">Aviso de privacidad</span>
        </x-slot:breadcrumb>
    </x-page-hero>

    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <article class="privacy-content max-w-none">
            {!! $settings->privacyNoticeHtml() !!}
        </article>
    </div>
</x-layout>