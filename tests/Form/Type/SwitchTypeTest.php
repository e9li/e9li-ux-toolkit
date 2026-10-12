<?php

namespace E9li\UxToolkit\Tests\Form\Type;

use E9li\UxToolkit\Form\Type\SwitchType;
use E9li\UxToolkit\Tests\Form\FormTypeTestCase;

final class SwitchTypeTest extends FormTypeTestCase
{
    public function testSubmitChecked(): void
    {
        $form = $this->factory->create(SwitchType::class);
        $form->submit('1');

        self::assertTrue($form->isSynchronized());
        self::assertTrue($form->isValid(), (string) $form->getErrors(true, false));
        self::assertTrue($form->getData());
    }

    public function testSubmitUnchecked(): void
    {
        $form = $this->factory->create(SwitchType::class, true);
        $form->submit(null);

        self::assertTrue($form->isSynchronized());
        self::assertFalse($form->getData());
    }

    public function testBlockPrefix(): void
    {
        $form = $this->factory->create(SwitchType::class);

        self::assertContains('e9li_switch', $form->createView()->vars['block_prefixes']);
    }
}
