<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class ContactIconTest extends TestCase
{
    public function test_it_renders_a_filled_decorative_icon_for_a_brand(): void
    {
        $html = Blade::render('<x-contact-icon name="telegram" />');

        $this->assertStringContainsString('data-icon="telegram"', $html);
        $this->assertStringContainsString('aria-hidden="true"', $html);
        $this->assertStringContainsString('h-4', $html);
        $this->assertStringContainsString('w-4', $html);
        $this->assertStringContainsString('shrink-0', $html);
        $this->assertStringContainsString('fill="currentColor"', $html);
    }

    public function test_it_renders_a_stroked_icon_that_inherits_the_current_color(): void
    {
        $html = Blade::render('<x-contact-icon name="phone" />');

        $this->assertStringContainsString('data-icon="phone"', $html);
        $this->assertStringContainsString('stroke="currentColor"', $html);
    }

    public function test_it_falls_back_to_a_generic_link_icon_for_an_unknown_name(): void
    {
        $html = Blade::render('<x-contact-icon name="mastodon" />');

        $this->assertStringContainsString('data-icon="link"', $html);
        $this->assertStringNotContainsString('data-icon="mastodon"', $html);
        $this->assertStringContainsString('aria-hidden="true"', $html);
    }
}
