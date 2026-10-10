<?php

namespace E9li\UxToolkit\Tests;

use E9li\UxToolkit\Theme\Theme;
use PHPUnit\Framework\TestCase;

final class ThemeTest extends TestCase
{
    public function testBlueRampAnchorsTheBaseHue(): void
    {
        $shades = (new Theme())->shades('#3b82f6');

        self::assertArrayHasKey(500, $shades);
        self::assertSame('oklch(63% 0.188 259.8)', $shades[500]);
        self::assertCount(11, $shades);
    }

    public function testTailwindPaletteCssInvertsInDarkMode(): void
    {
        $css = (new Theme())->toCss([
            'palettes' => [
                'primary' => ['mode' => 'tailwind', 'value' => 'indigo'],
            ],
            'radius' => '0.5rem',
        ]);

        self::assertStringContainsString('--ui-primary-500: var(--color-indigo-500);', $css);
        self::assertStringContainsString('--ui-primary-50: var(--color-indigo-950);', $css);
        self::assertStringContainsString('--ui-radius-default: 0.5rem;', $css);
    }

    public function testRejectsUnsafeCss(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        (new Theme())->toCss([
            'variables' => ['--ui-bg-page' => 'red; background: url(https://evil)'],
        ]);
    }
}
