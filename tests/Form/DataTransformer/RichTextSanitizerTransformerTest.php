<?php

namespace E9li\UxToolkit\Tests\Form\DataTransformer;

use E9li\UxToolkit\Form\DataTransformer\RichTextSanitizerTransformer;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Exception\TransformationFailedException;

final class RichTextSanitizerTransformerTest extends TestCase
{
    public function testReverseTransformStripsScripts(): void
    {
        $result = (new RichTextSanitizerTransformer())->reverseTransform('<script>alert(1)</script><p>Hi</p>');

        self::assertStringNotContainsString('script', $result);
        self::assertStringContainsString('<p>Hi</p>', $result);
    }

    public function testReverseTransformKeepsAllowedTags(): void
    {
        $html = '<p>Hello <strong>world</strong> <em>again</em></p><ul><li>one</li></ul>';

        self::assertSame($html, (new RichTextSanitizerTransformer())->reverseTransform($html));
    }

    public function testReverseTransformRespectsAllowedTagsOption(): void
    {
        $result = (new RichTextSanitizerTransformer(['p']))->reverseTransform('<p>Hi</p><ul><li>x</li></ul>');

        self::assertSame('<p>Hi</p>x', $result);
    }

    public function testEmptyValuesStayEmpty(): void
    {
        self::assertSame('', (new RichTextSanitizerTransformer())->reverseTransform(null));
        self::assertSame('', (new RichTextSanitizerTransformer())->reverseTransform('  '));
    }

    public function testTransformPassesValueThrough(): void
    {
        self::assertSame('<p>Hi</p>', (new RichTextSanitizerTransformer())->transform('<p>Hi</p>'));
        self::assertSame('', (new RichTextSanitizerTransformer())->transform(null));
    }

    public function testNonStringThrows(): void
    {
        $this->expectException(TransformationFailedException::class);

        (new RichTextSanitizerTransformer())->reverseTransform(['<p>']);
    }
}
