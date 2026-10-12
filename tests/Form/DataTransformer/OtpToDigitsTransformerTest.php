<?php

namespace E9li\UxToolkit\Tests\Form\DataTransformer;

use E9li\UxToolkit\Form\DataTransformer\OtpToDigitsTransformer;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Exception\TransformationFailedException;

final class OtpToDigitsTransformerTest extends TestCase
{
    public function testStripsNonDigits(): void
    {
        self::assertSame('123456', (new OtpToDigitsTransformer())->reverseTransform('123 456'));
        self::assertSame('123456', (new OtpToDigitsTransformer())->reverseTransform('123-456'));
    }

    public function testTruncatesToLength(): void
    {
        self::assertSame('1234', (new OtpToDigitsTransformer(4))->reverseTransform('12345678'));
    }

    public function testEmptyValuesStayEmpty(): void
    {
        self::assertSame('', (new OtpToDigitsTransformer())->reverseTransform(null));
        self::assertSame('', (new OtpToDigitsTransformer())->reverseTransform(''));
    }

    public function testNonScalarThrows(): void
    {
        $this->expectException(TransformationFailedException::class);

        (new OtpToDigitsTransformer())->reverseTransform(['1']);
    }
}
