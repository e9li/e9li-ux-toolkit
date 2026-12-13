<?php

namespace E9li\UxToolkit\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType as BaseMoneyType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Money amount stored as integer cents (input: integer, divisor: 100) and
 * rendered by the e9li MoneyInput control. Pass a different "divisor" or
 * "input" when the model data is not in cents.
 */
final class MoneyType extends AbstractType
{
    public function getParent(): string
    {
        return BaseMoneyType::class;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'currency' => 'CHF',
            'input' => 'integer',
            'divisor' => 100,
            'grouping' => false,
            'html5' => false,
        ]);
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars['currency'] = $options['currency'];
        $view->vars['grouping'] = $options['grouping'];
    }

    public function getBlockPrefix(): string
    {
        return 'e9li_money';
    }
}
