<?php

namespace E9li\UxToolkit\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Regex;

final class ColorPickerType extends AbstractType
{
    public const HEX_PATTERN = '/^#[0-9a-fA-F]{6}$/';

    public function getParent(): string
    {
        return TextType::class;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'empty_data' => '#000000',
            'constraints' => [
                new Regex(self::HEX_PATTERN, 'This is not a valid hex color.'),
            ],
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'e9li_color';
    }
}
