<?php

namespace E9li\UxToolkit\Tests\Form\DataTransformer;

use E9li\UxToolkit\Form\DataTransformer\TagListTransformer;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Exception\TransformationFailedException;

final class TagListTransformerTest extends TestCase
{
    public function testReverseTransformSplitsAndTrims(): void
    {
        self::assertSame(['alpha', 'beta'], (new TagListTransformer())->reverseTransform('alpha, beta'));
    }

    public function testReverseTransformDeduplicatesAndDropsEmpty(): void
    {
        self::assertSame(['alpha'], (new TagListTransformer())->reverseTransform('alpha,, alpha,'));
    }

    public function testReverseTransformEmpty(): void
    {
        self::assertSame([], (new TagListTransformer())->reverseTransform(null));
        self::assertSame([], (new TagListTransformer())->reverseTransform(''));
    }

    public function testCustomSeparator(): void
    {
        self::assertSame(['alpha', 'beta'], (new TagListTransformer(';'))->reverseTransform('alpha;beta'));
        self::assertSame('alpha;beta', (new TagListTransformer(';'))->transform(['alpha', 'beta']));
    }

    public function testTransformJoins(): void
    {
        self::assertSame('alpha,beta', (new TagListTransformer())->transform(['alpha', 'beta']));
        self::assertSame('', (new TagListTransformer())->transform(null));
    }

    public function testTransformRejectsNonArray(): void
    {
        $this->expectException(TransformationFailedException::class);

        (new TagListTransformer())->transform('alpha');
    }

    public function testEmptySeparatorThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new TagListTransformer('');
    }
}
