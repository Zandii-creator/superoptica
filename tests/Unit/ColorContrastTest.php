<?php

namespace Tests\Unit;

use Tests\TestCase;

class ColorContrastTest extends TestCase
{
    /**
     * Pares aprobados de la paleta:
     * - blanco sobre abismo (portada y bandas)
     * - navy sobre surface y mist (superficies de lectura)
     * - slate-600 sobre surface y mist (texto secundario)
     * - marca sobre surface (enlaces sobre fondo claro)
     * - sky sobre abismo (texto secundario sobre azul)
     * - blanco sobre marca (botones sobre superficie clara)
     * - sky sobre navy (navegación del header)
     */
    public function test_the_brand_palette_meets_the_minimum_contrast(): void
    {
        $slate = '#475569';

        $pairs = [
            ['#ffffff', $this->token('--color-abyss'), 'Texto blanco sobre azul profundo'],
            [$this->token('--color-navy'), $this->token('--color-mist'), 'Texto navy sobre la banda clara'],
            [$this->token('--color-navy'), $this->token('--color-surface'), 'Texto navy sobre superficie de página'],
            [$slate, $this->token('--color-mist'), 'Texto secundario sobre la banda clara'],
            [$slate, $this->token('--color-surface'), 'Texto secundario sobre superficie de página'],
            [$this->token('--color-brand'), $this->token('--color-surface'), 'Enlaces sobre superficie de página'],
            [$this->token('--color-sky'), $this->token('--color-abyss'), 'Texto secundario sobre azul profundo'],
            ['#ffffff', $this->token('--color-brand'), 'Texto blanco sobre el azul de marca'],
            [$this->token('--color-sky'), $this->token('--color-navy'), 'Navegación sobre el header'],
        ];

        foreach ($pairs as [$foreground, $background, $label]) {
            $ratio = $this->contrast($foreground, $background);

            $this->assertGreaterThanOrEqual(
                4.5,
                $ratio,
                sprintf('%s no cumple AA: %.2f:1.', $label, $ratio)
            );
        }
    }

    private function token(string $name): string
    {
        $css = file_get_contents(resource_path('css/app.css'));

        preg_match('/'.preg_quote($name, '/').':\s*(#[0-9a-fA-F]{6})/', $css, $matches);

        $this->assertNotEmpty($matches, "El token {$name} no existe o no es un color hexadecimal.");

        return $matches[1];
    }

    private function contrast(string $foreground, string $background): float
    {
        $light = $this->luminance($foreground);
        $dark = $this->luminance($background);

        return ($this->maximum($light, $dark) + 0.05) / ($this->minimum($light, $dark) + 0.05);
    }

    private function luminance(string $hex): float
    {
        $channels = array_map(
            fn (string $offset): float => hexdec(substr($hex, (int) $offset, 2)) / 255,
            [1, 3, 5]
        );

        $channels = array_map(
            fn (float $value): float => $value <= 0.03928
                ? $value / 12.92
                : (($value + 0.055) / 1.055) ** 2.4,
            $channels
        );

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }

    private function maximum(float $left, float $right): float
    {
        return $left > $right ? $left : $right;
    }

    private function minimum(float $left, float $right): float
    {
        return $left < $right ? $left : $right;
    }
}
