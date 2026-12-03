<?php

namespace Tests\Feature;

use App\Models\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    private const CATALOG_INTRO = 'Espejuelos, monturas, lentes de contacto y líquidos disponibles en nuestra tienda de Ciego de Ávila. Filtra por marca, tipo o material para encontrar el modelo que buscas.';

    private const STORE_INTRO = 'Estamos en el centro de la ciudad. Puedes venir a probarte las monturas, consultar por un servicio o escribirnos antes de pasar.';

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_the_home_page_renders_the_brand_and_the_catalog_call_to_action(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('20 20')
            ->assertSee('Ver el catálogo')
            ->assertSee(route('catalog.index'), false);
    }

    public function test_the_home_page_uses_the_hero_texts_configured_in_the_panel(): void
    {
        SiteSettings::current()->update([
            'hero_title' => 'Tu visión merece lo mejor',
            'hero_subtitle' => 'Monturas y lentes de contacto en el centro de la ciudad.',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Tu visión merece lo mejor')
            ->assertSee('Monturas y lentes de contacto en el centro de la ciudad.');
    }

    public function test_the_home_hero_offers_a_catalog_panel_on_small_screens(): void
    {
        $xpath = $this->xpathFor($this->get('/')->assertOk()->getContent());
        $panels = $xpath->query('//*[@data-hero-carousel]//*[@data-hero-carousel-panel]');

        $this->assertSame(2, $panels->length, 'El carrusel del hero no tiene dos paneles.');

        $first = $panels->item(0);

        $this->assertSame('Catálogo', trim($xpath->query('.//h2', $first)->item(0)->textContent));
        $this->assertStringContainsString(self::CATALOG_INTRO, $first->textContent);

        $link = $xpath->query('.//a[contains(normalize-space(.), "Ver el catálogo")]', $first)->item(0);

        $this->assertNotNull($link, 'El panel de catálogo no tiene la acción "Ver el catálogo".');
        $this->assertSame(route('catalog.index'), $link->getAttribute('href'));
    }

    public function test_the_home_hero_store_panel_links_to_whatsapp_when_the_number_is_configured(): void
    {
        SiteSettings::current()->update(['whatsapp_number' => '535518564']);

        $xpath = $this->xpathFor($this->get('/')->assertOk()->getContent());
        $second = $xpath->query('//*[@data-hero-carousel]//*[@data-hero-carousel-panel]')->item(1);

        $this->assertSame('Visítanos en Ciego de Ávila', trim($xpath->query('.//h2', $second)->item(0)->textContent));
        $this->assertStringContainsString(self::STORE_INTRO, $second->textContent);

        $link = $xpath->query('.//a[contains(normalize-space(.), "Consultar por WhatsApp")]', $second)->item(0);

        $this->assertNotNull($link, 'El panel de tienda no tiene la acción de WhatsApp.');
        $this->assertStringStartsWith('https://wa.me/535518564', $link->getAttribute('href'));
    }

    public function test_the_home_hero_store_panel_falls_back_to_the_store_page_without_whatsapp(): void
    {
        SiteSettings::current()->update(['whatsapp_number' => null]);

        $html = $this->get('/')->assertOk()->getContent();
        $xpath = $this->xpathFor($html);
        $second = $xpath->query('//*[@data-hero-carousel]//*[@data-hero-carousel-panel]')->item(1);

        $link = $xpath->query('.//a[contains(normalize-space(.), "Ver horarios y cómo llegar")]', $second)->item(0);

        $this->assertNotNull($link, 'El panel de tienda no ofrece la alternativa sin WhatsApp.');
        $this->assertSame(route('store.index'), $link->getAttribute('href'));
        $this->assertStringNotContainsString('wa.me', $xpath->query('//*[@data-hero-carousel]')->item(0)->textContent);
    }

    public function test_the_home_hero_carousel_has_no_visible_pause_control(): void
    {
        $xpath = $this->xpathFor($this->get('/')->assertOk()->getContent());
        $hero = $xpath->query('//*[@data-hero-carousel]')->item(0);

        $this->assertNotNull($hero, 'La portada no incluye el carrusel del hero.');
        $this->assertStringNotContainsString('Pausar carrusel', $hero->textContent);
        $this->assertStringNotContainsString('Reanudar carrusel', $hero->textContent);
        $this->assertSame(0, $xpath->query('//*[@data-hero-carousel]//*[@aria-pressed]')->length);
        $this->assertSame(0, $xpath->query('//*[@data-hero-carousel]//button')->length);
    }

    public function test_the_home_hero_carousel_keeps_the_copy_of_the_catalog_and_store_heroes(): void
    {
        $home = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString(self::CATALOG_INTRO, $home);
        $this->assertStringContainsString(self::STORE_INTRO, $home);

        $this->assertStringContainsString(self::CATALOG_INTRO, $this->get('/catalogo')->assertOk()->getContent());
        $this->assertStringContainsString(self::STORE_INTRO, $this->get('/tienda')->assertOk()->getContent());
    }

    public function test_the_home_hero_carousel_shows_two_passive_progress_bars(): void
    {
        $xpath = $this->xpathFor($this->get('/')->assertOk()->getContent());
        $bars = $xpath->query('//*[@data-hero-carousel]//*[@data-hero-carousel-bar]');

        $this->assertSame(2, $bars->length, 'El carrusel no muestra dos barras de progreso.');

        foreach ($bars as $bar) {
            $this->assertFalse($bar->hasAttribute('role'));
            $this->assertFalse($bar->hasAttribute('tabindex'));
            $this->assertSame('span', strtolower($bar->nodeName));
            $this->assertTrue(
                $this->hasHiddenAncestor($bar),
                'Las barras no viven dentro de un contenedor aria-hidden.',
            );
        }
    }

    private function hasHiddenAncestor(\DOMNode $node): bool
    {
        for ($ancestor = $node->parentNode; $ancestor !== null; $ancestor = $ancestor->parentNode) {
            if ($ancestor instanceof \DOMElement && $ancestor->getAttribute('aria-hidden') === 'true') {
                return true;
            }
        }

        return false;
    }

    public function test_the_home_hero_panels_are_full_bleed_with_a_centered_light_action(): void
    {
        $xpath = $this->xpathFor($this->get('/')->assertOk()->getContent());
        $panels = $xpath->query('//*[@data-hero-carousel]//*[@data-hero-carousel-panel]');

        $this->assertSame(2, $panels->length);

        foreach ($panels as $panel) {
            $classes = $panel->getAttribute('class');

            $this->assertStringNotContainsString('border', $classes);
            $this->assertStringNotContainsString('bg-white', $classes);
            $this->assertStringNotContainsString('rounded', $classes);
            $this->assertStringContainsString('basis-full', $classes);

            $action = $xpath->query('.//a[contains(concat(" ", normalize-space(@class), " "), " btn-light ")]', $panel)->item(0);

            $this->assertNotNull($action, 'La acción del panel no usa el estilo claro.');
            $this->assertStringContainsString(
                'justify-center',
                $action->parentNode->getAttribute('class'),
                'La acción del panel no está centrada.',
            );
        }
    }

    private function xpathFor(string $html): \DOMXPath
    {
        $dom = new \DOMDocument;
        @$dom->loadHTML('<?xml encoding="UTF-8">'.$html);

        return new \DOMXPath($dom);
    }
}
