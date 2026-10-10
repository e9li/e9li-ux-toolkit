<?php

namespace E9li\UxToolkit\Form;

use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class SearchableChoiceExtension extends AbstractTypeExtension
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['e9li_searchable' => false]);
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars['e9li_searchable'] = $options['e9li_searchable'];
    }

    public static function getExtendedTypes(): iterable
    {
        return [ChoiceType::class];
    }
}
