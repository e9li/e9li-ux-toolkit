<?php

namespace E9li\UxToolkit\Tests\Form\Type;

use E9li\UxToolkit\Form\Type\DatePickerType;
use E9li\UxToolkit\Tests\Form\FormTypeTestCase;

final class DatePickerTypeTest extends FormTypeTestCase
{
    public function testSubmitReturnsDateTimeImmutable(): void
    {
        $form = $this->factory->create(DatePickerType::class);
        $form->submit('2026-10-09');

        self::assertTrue($form->isSynchronized());
        self::assertTrue($form->isValid(), (string) $form->getErrors(true, false));
        self::assertInstanceOf(\DateTimeImmutable::class, $form->getData());
        self::assertSame('2026-10-09', $form->getData()->format('Y-m-d'));
    }

    public function testViewValueIsIsoString(): void
    {
        $form = $this->factory->create(DatePickerType::class, new \DateTimeImmutable('2026-10-09'));

        self::assertSame('2026-10-09', $form->createView()->vars['value']);
    }

    public function testSubmitGarbageIsNotValid(): void
    {
        $form = $this->factory->create(DatePickerType::class);
        $form->submit('not-a-date');

        self::assertFalse($form->isValid());
    }
}
