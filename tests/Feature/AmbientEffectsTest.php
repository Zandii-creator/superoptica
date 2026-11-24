<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class AmbientEffectsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_the_public_pages_render_decorative_effect_layers_without_canvas(): void
    {
        foreach (['/', '/catalogo', '/servicios', '/tienda'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();

            $this->assertStringNotContainsString('<canvas', $html, "La página {$url} usa canvas.");

            foreach (['fx-aurora', 'fx-orbs', 'fx-dust'] as $layer) {
                $this->assertMatchesRegularExpression(
                    '/class="[^"]*\b'.$layer.'\b[^"]*\bpointer-events-none\b[^"]*"[^>]*aria-hidden="true"/',
                    $html,
                    "La capa {$layer} falta o no es decorativa en {$url}."
                );
            }
        }
    }

    public function test_the_ambient_layers_move_slowly_and_shrink_on_small_screens(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));

        preg_match('/animation:\s*fx-drift\s+(\d+)s/', $css, $drift);
        $this->assertNotEmpty($drift, 'La animación fx-drift no declara su duración.');
        $this->assertGreaterThanOrEqual(20, (int) $drift[1], 'Los orbes se mueven más rápido de lo permitido.');

        $this->assertMatchesRegularExpression('/@media\s*\(max-width:\s*639px\)\s*\{/', $css);
        $this->assertMatchesRegularExpression(
            '/@media\s*\(max-width:\s*639px\)[\s\S]*?\.fx-dust\s*\{\s*display:\s*none/',
            $css,
            'El polvo no se desactiva en pantallas pequeñas.'
        );
        $this->assertMatchesRegularExpression(
            '/@media\s*\(max-width:\s*639px\)[\s\S]*?\.fx-orbs\s+span:nth-child\(n\s*\+\s*2\)\s*\{\s*display:\s*none/',
            $css,
            'Los orbes no se reducen en pantallas pequeñas.'
        );
    }
}
