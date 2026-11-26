<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ProductSurfaceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_the_twenty_twenty_seal_uses_a_gradient_ring(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));

        $this->assertStringContainsString('.seal-ring', $css);
        $this->assertMatchesRegularExpression(
            '/\.seal-ring\s*\{[\s\S]*?conic-gradient/',
            $css,
            'El sello no declara un anillo de gradiente.'
        );

        $this->get('/')->assertOk()->assertSee('seal-ring');
    }

    public function test_product_cards_stay_on_the_light_surface_without_effects(): void
    {
        $brand = Brand::factory()->create(['name' => 'Ray-Ban']);
        Product::factory()->for($brand)->create(['model' => '82278']);

        $html = $this->get('/catalogo')->assertOk()->getContent();

        preg_match('/<article[^>]*>/', $html, $card);

        $this->assertNotEmpty($card, 'No se encontró la tarjeta de producto.');
        $this->assertStringContainsString('surface', $card[0], 'La tarjeta no usa la superficie clara.');
        $this->assertStringNotContainsString('fx-', $card[0], 'La tarjeta de producto no debe llevar efectos.');
    }

    public function test_the_light_surfaces_are_soft_and_photos_stay_pure_white(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));

        $this->assertMatchesRegularExpression('/--color-surface:\s*#(?!ffffff)[0-9a-fA-F]{6}/', $css);
        $this->assertMatchesRegularExpression('/--color-mist:\s*#(?!ffffff)[0-9a-fA-F]{6}/', $css);
        $this->assertMatchesRegularExpression('/--color-photo:\s*#ffffff/', $css);
    }

    public function test_product_photo_areas_use_the_photo_token(): void
    {
        $card = file_get_contents(resource_path('views/components/product-card.blade.php'));
        $gallery = file_get_contents(resource_path('views/livewire/product-gallery.blade.php'));

        $this->assertStringContainsString('bg-photo', $card);
        $this->assertStringNotContainsString('bg-white', $card);

        $this->assertGreaterThanOrEqual(
            2,
            substr_count($gallery, 'bg-photo'),
            'La galería no usa bg-photo en la imagen principal y las miniaturas.'
        );
        $this->assertStringNotContainsString('bg-white', $gallery);
    }

    public function test_prices_are_rendered_on_the_light_surface_in_cup(): void
    {
        $product = Product::factory()->create([
            'model' => '82278',
            'price_from' => 1500,
        ]);

        $html = $this->get(route('products.show', $product))->assertOk()->getContent();

        $this->assertStringContainsString('1,500 CUP', $html);
        $this->assertMatchesRegularExpression('/class="[^"]*text-navy[^"]*"[^>]*>\s*Desde 1,500 CUP/', $html);
    }
}
