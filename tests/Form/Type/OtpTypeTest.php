<?php

namespace E9li\UxToolkit\Tests\Form\Type;

use E9li\UxToolkit\Form\Type\OtpType;
use E9li\UxToolkit\Tests\Form\FormTypeTestCase;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;

final class OtpTypeTest extends FormTypeTestCase
{
    public function testSubmitStripsSeparators(): void
    {
        $form = $this->factory->create(OtpType::class);
        $form->submit('123 456');

        self::assertTrue($form->isValid(), (string) $form->getErrors(true, false));
        self::assertSame('123456', $form->getData());
    }

    public function testSubmitWrongLengthIsInvalid(): void
    {
        $form = $this->factory->create(OtpType::class);
        $form->submit('12345');

        self::assertFalse($form->isValid());
    }

    public function testLengthOptionExposedToView(): void
    {
        $form = $this->factory->create(OtpType::class, null, ['length' => 8]);

        self::assertSame(8, $form->createView()->vars['length']);
    }

    public function testLengthOutOfRangeIsRejected(): void
    {
        $this->expectException(InvalidOptionsException::class);

        $this->factory->create(OtpType::class, null, ['length' => 2]);
    }

    public function testEmptySubmitStaysEmptyAndSkipsPattern(): void
    {
        $form = $this->factory->create(OtpType::class, null, ['required' => false]);
        $form->submit('');

        self::assertTrue($form->isValid(), (string) $form->getErrors(true, false));
        self::assertSame('', $form->getData());
    }
}
