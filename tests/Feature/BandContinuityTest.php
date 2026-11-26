<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class BandContinuityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_the_services_band_continues_the_hero_without_a_seam(): void
    {
        Service::factory()->create();

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertMatchesRegularExpression(
            '/<section[^>]*class="[^"]*\bpage-hero--home\b[^"]*"[^>]*>/',
            $html,
            'El hero no declara el modificador de unión con la banda.'
        );

        preg_match('/<section[^>]*id="servicios"[^>]*>/', $html, $band);

        $this->assertNotEmpty($band, 'No se encontró la banda de servicios.');
        $this->assertMatchesRegularExpression('/class="[^"]*\bband\b[^"]*"/', $band[0], 'La banda no usa la clase band.');
        $this->assertStringNotContainsString('border-y', $band[0], 'La banda conserva la línea de costura.');

        preg_match('/<section[^>]*id="servicios"[\s\S]*?<\/section>/', $html, $bandBody);

        $this->assertNotEmpty($bandBody, 'No se pudo leer el contenido de la banda.');
        $this->assertStringNotContainsString('fx-', $bandBody[0], 'La banda no debe llevar capas ambientales.');
    }

    public function test_the_temporary_union_lives_in_reversible_tokens(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));

        $this->assertMatchesRegularExpression('/--color-band:\s*#[0-9a-fA-F]{6}/', $css);
        $this->assertMatchesRegularExpression('/--seam-fade:\s*[\d.]+rem/', $css);
        $this->assertStringContainsString('Unión temporal hero-banda', $css);

        $this->assertMatchesRegularExpression('/\.page-hero--home::after/', $css);

        preg_match('/\.page-hero--home::after\s*\{([\s\S]*?)\}/', $css, $fade);

        $this->assertNotEmpty($fade, 'El hero no define el fundido hacia la banda.');
        $this->assertStringContainsString('var(--seam-fade)', $fade[1], 'El fundido no usa la perilla de reversión.');
        $this->assertStringContainsString('var(--color-band)', $fade[1], 'El fundido no termina en el tono de la banda.');

        preg_match('/\.frame\.band\s*\{([\s\S]*?)\}/', $css, $bandRule);

        $this->assertNotEmpty($bandRule, 'La banda no tiene una regla propia.');
        $this->assertStringContainsString('var(--color-band)', $bandRule[1], 'La banda no usa el tono de unión.');
        $this->assertStringNotContainsString('135deg', $bandRule[1], 'La banda no debe reiniciar el degradado diagonal.');
    }
}
