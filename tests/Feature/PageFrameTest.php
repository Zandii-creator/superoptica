<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PageFrameTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_the_body_uses_the_light_reading_surface(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/<body[^>]*class="[^"]*\bbg-surface\b[^"]*"/', $html);
    }

    public function test_the_header_is_a_permanent_blue_frame_without_javascript(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/<header[^>]*class="[^"]*\bframe\b[^"]*"/', $html);
        $this->assertStringNotContainsString('onscroll', $html);
        $this->assertStringNotContainsString('data-scrolled', $html);
    }

    public function test_the_footer_closes_the_page_in_a_light_tone(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/<footer[^>]*class="[^"]*\bbg-mist\b[^"]*"/', $html);
        $this->assertMatchesRegularExpression('/<footer[\s\S]*class="hairline"/', $html);
    }

    public function test_the_public_pages_start_with_the_blue_page_hero(): void
    {
        foreach (['/catalogo', '/servicios', '/tienda'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();

            $this->assertStringContainsString('class="page-hero', $html, "La página {$url} no tiene page-hero.");
            $this->assertStringContainsString('aria-label="Ruta de navegación"', $html, "La página {$url} no tiene migaja de pan.");
        }
    }

    public function test_the_product_page_also_starts_with_the_blue_page_hero(): void
    {
        $product = Product::factory()->for(Brand::factory())->create([
            'model' => '82278',
            'slug' => 'modelo-82278',
        ]);

        $html = $this->get(route('products.show', $product))->assertOk()->getContent();

        $this->assertStringContainsString('class="page-hero', $html);
        $this->assertStringContainsString('aria-label="Ruta de navegación"', $html);
    }
}
