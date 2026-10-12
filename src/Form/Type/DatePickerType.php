<?php

namespace E9li\UxToolkit\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class DatePickerType extends AbstractType
{
    public function getParent(): string
    {
        return DateType::class;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'widget' => 'single_text',
            'html5' => false,
            'input' => 'datetime_immutable',
            'format' => 'yyyy-MM-dd',
        ]);

        $resolver->setAllowedValues('widget', ['single_text']);
    }

    public function getBlockPrefix(): string
    {
        return 'e9li_date';
    }
}
