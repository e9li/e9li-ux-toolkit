<?php

namespace E9li\UxToolkit\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class TimePickerType extends AbstractType
{
    public function getParent(): string
    {
        return TimeType::class;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'widget' => 'single_text',
            'html5' => false,
            'input' => 'string',
            'input_format' => 'H:i',
            'with_seconds' => false,
        ]);

        $resolver->setAllowedValues('widget', ['single_text']);
    }

    public function getBlockPrefix(): string
    {
        return 'e9li_time';
    }
}
