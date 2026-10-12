<?php

namespace E9li\UxToolkit\Tests\Form\DataTransformer;

use E9li\UxToolkit\Form\DataTransformer\PhoneNumberTransformer;
use PHPUnit\Framework\TestCase;

final class PhoneNumberTransformerTest extends TestCase
{
    public function testInternationalNumberKeepsPlus(): void
    {
        self::assertSame('+41790000000', (new PhoneNumberTransformer())->reverseTransform('+41 79 000 00 00'));
    }

    public function testDoubleZeroBecomesPlus(): void
    {
        self::assertSame('+49790000000', (new PhoneNumberTransformer())->reverseTransform('0049 79 000 00 00'));
    }

    public function testNationalNumberWithRegion(): void
    {
        self::assertSame('+41790000000', (new PhoneNumberTransformer('CH'))->reverseTransform('079 000 00 00'));
        self::assertSame('+49790000000', (new PhoneNumberTransformer('DE'))->reverseTransform('079 000 00 00'));
    }

    public function testNationalNumberWithoutRegionKeepsDigits(): void
    {
        self::assertSame('0790000000', (new PhoneNumberTransformer())->reverseTransform('079 000 00 00'));
    }

    public function testUnknownRegionFallsBackToDigits(): void
    {
        self::assertSame('0790000000', (new PhoneNumberTransformer('XX'))->reverseTransform('079 000 00 00'));
    }

    public function testEmptyValuesStayEmpty(): void
    {
        self::assertSame('', (new PhoneNumberTransformer('CH'))->reverseTransform(null));
        self::assertSame('', (new PhoneNumberTransformer('CH'))->reverseTransform('   '));
    }

    public function testTransformPassesValueThrough(): void
    {
        self::assertSame('+41790000000', (new PhoneNumberTransformer())->transform('+41790000000'));
        self::assertSame('', (new PhoneNumberTransformer())->transform(null));
    }
}
