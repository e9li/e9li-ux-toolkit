<?php

namespace E9li\UxToolkit\Form\Type;

use E9li\UxToolkit\Form\DataTransformer\OtpToDigitsTransformer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Regex;

final class OtpType extends AbstractType
{
    public function getParent(): string
    {
        return TextType::class;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->addViewTransformer(new OtpToDigitsTransformer($options['length']));
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars['length'] = $options['length'];
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'length' => 6,
            'constraints' => static fn (Options $options): array => [
                new Regex('#^\d{'.$options['length'].'}$#', 'This code should only contain digits.'),
            ],
        ]);

        $resolver->setAllowedTypes('length', 'int');
        $resolver->setAllowedValues('length', static fn (int $length): bool => $length >= 4 && $length <= 10);
    }

    public function getBlockPrefix(): string
    {
        return 'e9li_otp';
    }
}
