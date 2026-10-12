<?php

namespace E9li\UxToolkit\Tests\Form\Type;

use E9li\UxToolkit\Form\Type\MoneyType;
use E9li\UxToolkit\Tests\Form\FormTypeTestCase;

final class MoneyTypeTest extends FormTypeTestCase
{
    protected function setUp(): void
    {
        \Locale::setDefault('en');
        parent::setUp();
    }

    public function testSubmitReturnsIntegerCents(): void
    {
        $form = $this->factory->create(MoneyType::class);
        $form->submit('1200.50');

        self::assertTrue($form->isSynchronized());
        self::assertTrue($form->isValid(), (string) $form->getErrors(true, false));
        self::assertSame(120050, $form->getData());
    }

    public function testModelCentsRenderAsLocalizedString(): void
    {
        $form = $this->factory->create(MoneyType::class, 120050);

        self::assertSame('1200.50', $form->createView()->vars['value']);
    }

    public function testCurrencyViewVarDefaultsToChf(): void
    {
        $form = $this->factory->create(MoneyType::class);

        self::assertSame('CHF', $form->createView()->vars['currency']);
    }

    public function testCurrencyOption(): void
    {
        $form = $this->factory->create(MoneyType::class, null, ['currency' => 'EUR']);

        self::assertSame('EUR', $form->createView()->vars['currency']);
    }

    public function testDivisorOption(): void
    {
        $form = $this->factory->create(MoneyType::class, null, ['divisor' => 1, 'input' => 'float']);
        $form->submit('1200.50');

        self::assertTrue($form->isValid(), (string) $form->getErrors(true, false));
        self::assertSame(1200.5, $form->getData());
    }
}
