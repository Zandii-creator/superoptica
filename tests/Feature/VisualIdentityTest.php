<?php

namespace Tests\Feature;

use Tests\TestCase;

class VisualIdentityTest extends TestCase
{
    private function stylesheet(): string
    {
        return file_get_contents(resource_path('css/app.css'));
    }

    public function test_the_identity_tokens_are_defined_in_the_stylesheet(): void
    {
        $css = $this->stylesheet();

        foreach ([
            '--color-navy',
            '--color-brand',
            '--color-brand-dark',
            '--color-brand-soft',
            '--color-abyss',
            '--color-surface',
            '--color-mist',
            '--color-line',
            '--color-azure',
            '--color-sky',
            '--color-focus-light',
            '--fx-opacity',
            '--fx-dust-opacity',
            '--fx-blur',
            '--font-display',
        ] as $token) {
            $this->assertStringContainsString($token, $css, "Falta el token {$token} en app.css.");
        }
    }

    public function test_the_intention_classes_live_in_the_stylesheet(): void
    {
        $css = $this->stylesheet();

        foreach (['.frame', '.page-hero', '.surface', '.hairline'] as $class) {
            $this->assertStringContainsString($class, $css, "Falta la clase de intención {$class}.");
        }
    }

    public function test_the_stylesheet_neutralizes_animations_when_motion_is_reduced(): void
    {
        $css = $this->stylesheet();
        $position = strpos($css, '@media (prefers-reduced-motion: reduce)');

        $this->assertNotFalse($position, 'Falta el bloque de movimiento reducido.');

        $block = substr($css, $position);

        foreach (['.fx-aurora', '.fx-orbs', '.fx-dust', 'animation: none'] as $needle) {
            $this->assertStringContainsString($needle, $block, "El bloque de movimiento reducido no cubre {$needle}.");
        }
    }
}
