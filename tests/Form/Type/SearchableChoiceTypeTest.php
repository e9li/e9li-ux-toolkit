<?php

namespace E9li\UxToolkit\Tests\Form\Type;

use E9li\UxToolkit\Form\Type\SearchableChoiceType;
use E9li\UxToolkit\Tests\Form\FormTypeTestCase;

final class SearchableChoiceTypeTest extends FormTypeTestCase
{
    private const CHOICES = ['Switzerland' => 'ch', 'Germany' => 'de'];

    public function testSubmitChoice(): void
    {
        $form = $this->factory->create(SearchableChoiceType::class, null, ['choices' => self::CHOICES]);
        $form->submit('ch');

        self::assertTrue($form->isSynchronized());
        self::assertTrue($form->isValid(), (string) $form->getErrors(true, false));
        self::assertSame('ch', $form->getData());
    }

    public function testBlockPrefix(): void
    {
        $form = $this->factory->create(SearchableChoiceType::class, null, ['choices' => self::CHOICES]);

        self::assertContains('e9li_searchable_choice', $form->createView()->vars['block_prefixes']);
    }

    public function testSubmitUnknownChoiceIsInvalid(): void
    {
        $form = $this->factory->create(SearchableChoiceType::class, null, ['choices' => self::CHOICES]);
        $form->submit('xx');

        self::assertFalse($form->isValid());
    }
}
