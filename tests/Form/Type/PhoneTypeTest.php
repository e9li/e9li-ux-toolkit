<?php

namespace E9li\UxToolkit\Tests\Form\Type;

use E9li\UxToolkit\Form\Type\PhoneType;
use E9li\UxToolkit\Tests\Form\FormTypeTestCase;

final class PhoneTypeTest extends FormTypeTestCase
{
    public function testSubmitNormalizesFormattedInternationalNumber(): void
    {
        $form = $this->factory->create(PhoneType::class);
        $form->submit('+41 79 000 00 00');

        self::assertTrue($form->isValid(), (string) $form->getErrors(true, false));
        self::assertSame('+41790000000', $form->getData());
    }

    public function testSubmitNationalNumberUsesRegion(): void
    {
        $form = $this->factory->create(PhoneType::class, null, ['region' => 'CH']);
        $form->submit('079 000 00 00');

        self::assertTrue($form->isValid(), (string) $form->getErrors(true, false));
        self::assertSame('+41790000000', $form->getData());
    }

    public function testSubmitDoubleZeroPrefix(): void
    {
        $form = $this->factory->create(PhoneType::class);
        $form->submit('0041 79 000 00 00');

        self::assertSame('+41790000000', $form->getData());
    }
}
