<?php

namespace E9li\UxToolkit\Tests\Form\Extension;

use E9li\UxToolkit\Tests\Form\FormTypeTestCase;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;

final class FormTypeExtensionTest extends FormTypeTestCase
{
    public function testSizeDefaultsToBundleDefault(): void
    {
        $form = $this->factory->create(TextType::class);

        self::assertSame('md', $form->createView()->vars['e9li_size']);
    }

    public function testSizeOption(): void
    {
        $form = $this->factory->create(TextType::class, null, ['e9li_size' => 'lg']);

        self::assertSame('lg', $form->createView()->vars['e9li_size']);
    }

    public function testInvalidSizeIsRejected(): void
    {
        $this->expectException(InvalidOptionsException::class);

        $this->factory->create(TextType::class, null, ['e9li_size' => 'xl']);
    }
}
