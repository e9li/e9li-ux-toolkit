<?php

namespace E9li\UxToolkit\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Single-select choice rendered as the e9li radio group. Equivalent to a
 * ChoiceType with "expanded" forced to true.
 */
final class RadioGroupType extends AbstractType
{
    public function getParent(): string
    {
        return ChoiceType::class;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'expanded' => true,
            'multiple' => false,
        ]);

        $resolver->setAllowedValues('expanded', [true]);
        $resolver->setAllowedValues('multiple', [false]);
    }

    public function getBlockPrefix(): string
    {
        return 'e9li_radio_group';
    }
}
