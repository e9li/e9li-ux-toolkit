<?php

namespace E9li\UxToolkit\Tests\Form\Type;

use E9li\UxToolkit\Form\Type\ColorPickerType;
use E9li\UxToolkit\Tests\Form\FormTypeTestCase;

final class ColorPickerTypeTest extends FormTypeTestCase
{
    public function testSubmitValidHexColor(): void
    {
        $form = $this->factory->create(ColorPickerType::class);
        $form->submit('#3b82f6');

        self::assertTrue($form->isSynchronized());
        self::assertTrue($form->isValid(), (string) $form->getErrors(true, false));
        self::assertSame('#3b82f6', $form->getData());
    }

    public function testSubmitInvalidHexColor(): void
    {
        $form = $this->factory->create(ColorPickerType::class);
        $form->submit('blue');

        self::assertFalse($form->isValid());
    }

    public function testBlockPrefix(): void
    {
        $form = $this->factory->create(ColorPickerType::class);

        self::assertContains('e9li_color', $form->createView()->vars['block_prefixes']);
    }
}
