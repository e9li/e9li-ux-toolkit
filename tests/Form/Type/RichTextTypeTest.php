<?php

namespace E9li\UxToolkit\Tests\Form\Type;

use E9li\UxToolkit\Form\Type\RichTextType;
use E9li\UxToolkit\Tests\Form\FormTypeTestCase;

final class RichTextTypeTest extends FormTypeTestCase
{
    public function testSubmitStripsDisallowedTags(): void
    {
        $form = $this->factory->create(RichTextType::class);
        $form->submit('<script>alert(1)</script><p>Hello <strong>world</strong></p>');

        self::assertTrue($form->isValid(), (string) $form->getErrors(true, false));
        self::assertSame('<p>Hello <strong>world</strong></p>', $form->getData());
    }

    public function testPurifyCanBeDisabled(): void
    {
        $form = $this->factory->create(RichTextType::class, null, ['purify' => false]);
        $form->submit('<script>alert(1)</script>');

        self::assertTrue($form->isValid(), (string) $form->getErrors(true, false));
        self::assertSame('<script>alert(1)</script>', $form->getData());
    }

    public function testAllowedTagsOption(): void
    {
        $form = $this->factory->create(RichTextType::class, null, ['allowed_tags' => ['p']]);
        $form->submit('<p>Hello</p><ul><li>nope</li></ul>');

        self::assertSame('<p>Hello</p>nope', $form->getData());
    }
}
