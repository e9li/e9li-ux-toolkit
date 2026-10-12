<?php

namespace E9li\UxToolkit\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Single-select choice rendered as the e9li searchable select. Filtering
 * happens client-side over the given choices.
 */
final class SearchableChoiceType extends AbstractType
{
    public function getParent(): string
    {
        return ChoiceType::class;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'expanded' => false,
            'multiple' => false,
        ]);

        $resolver->setAllowedValues('expanded', [false]);
        $resolver->setAllowedValues('multiple', [false]);
    }

    public function getBlockPrefix(): string
    {
        return 'e9li_searchable_choice';
    }
}
