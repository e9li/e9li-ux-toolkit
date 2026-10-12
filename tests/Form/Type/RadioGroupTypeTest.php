<?php

namespace E9li\UxToolkit\Tests\Form\Type;

use E9li\UxToolkit\Form\Type\RadioGroupType;
use E9li\UxToolkit\Tests\Form\FormTypeTestCase;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;

final class RadioGroupTypeTest extends FormTypeTestCase
{
    private const CHOICES = ['Admin' => 'admin', 'Editor' => 'editor'];

    public function testSubmitChoice(): void
    {
        $form = $this->factory->create(RadioGroupType::class, null, ['choices' => self::CHOICES]);
        $form->submit('editor');

        self::assertTrue($form->isSynchronized());
        self::assertTrue($form->isValid(), (string) $form->getErrors(true, false));
        self::assertSame('editor', $form->getData());
    }

    public function testIsExpandedAndNotMultiple(): void
    {
        $form = $this->factory->create(RadioGroupType::class, null, ['choices' => self::CHOICES]);
        $view = $form->createView();

        self::assertTrue($view->vars['expanded']);
        self::assertFalse($view->vars['multiple']);
        self::assertCount(2, $view->children);
        self::assertContains('e9li_radio_group', $view->vars['block_prefixes']);
    }

    public function testMultipleIsRejected(): void
    {
        $this->expectException(InvalidOptionsException::class);

        $this->factory->create(RadioGroupType::class, null, ['choices' => self::CHOICES, 'multiple' => true]);
    }
}
