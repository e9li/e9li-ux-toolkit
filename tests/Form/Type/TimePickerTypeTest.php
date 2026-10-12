<?php

namespace E9li\UxToolkit\Tests\Form\Type;

use E9li\UxToolkit\Form\Type\TimePickerType;
use E9li\UxToolkit\Tests\Form\FormTypeTestCase;

final class TimePickerTypeTest extends FormTypeTestCase
{
    public function testSubmitReturnsString(): void
    {
        $form = $this->factory->create(TimePickerType::class);
        $form->submit('09:30');

        self::assertTrue($form->isSynchronized());
        self::assertTrue($form->isValid(), (string) $form->getErrors(true, false));
        self::assertSame('09:30', $form->getData());
    }

    public function testSubmitGarbageIsNotValid(): void
    {
        $form = $this->factory->create(TimePickerType::class);
        $form->submit('25:99');

        self::assertFalse($form->isValid());
    }
}
