<?php

namespace E9li\UxToolkit\Form\Extension;

use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Adds the "e9li_size" option to every field. The form theme reads the
 * "e9li_size" view variable to pick the control scale (sm, md, lg).
 */
final class FormTypeExtension extends AbstractTypeExtension
{
    public function __construct(
        private readonly string $defaultSize = 'md',
    ) {
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['e9li_size' => null]);
        $resolver->setAllowedTypes('e9li_size', ['null', 'string']);
        $resolver->setAllowedValues('e9li_size', [null, 'sm', 'md', 'lg']);
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars['e9li_size'] = $options['e9li_size'] ?? $this->defaultSize;
    }

    public static function getExtendedTypes(): iterable
    {
        return [FormType::class];
    }
}
