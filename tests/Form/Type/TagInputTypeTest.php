<?php

namespace E9li\UxToolkit\Tests\Form\Type;

use E9li\UxToolkit\Form\Type\TagInputType;
use E9li\UxToolkit\Tests\Form\FormTypeTestCase;

final class TagInputTypeTest extends FormTypeTestCase
{
    public function testSubmitReturnsTagList(): void
    {
        $form = $this->factory->create(TagInputType::class);
        $form->submit('alpha, beta ,alpha,');

        self::assertTrue($form->isSynchronized());
        self::assertTrue($form->isValid(), (string) $form->getErrors(true, false));
        self::assertSame(['alpha', 'beta'], $form->getData());
    }

    public function testModelListRendersAsJoinedString(): void
    {
        $form = $this->factory->create(TagInputType::class, ['alpha', 'beta']);

        self::assertSame('alpha,beta', $form->createView()->vars['value']);
    }

    public function testCustomSeparator(): void
    {
        $form = $this->factory->create(TagInputType::class, null, ['separator' => ';']);
        $form->submit('alpha; beta');

        self::assertSame(['alpha', 'beta'], $form->getData());
        self::assertSame(';', $form->createView()->vars['separator']);
    }
}
