<?php

namespace E9li\UxToolkit\Form\Type;

use E9li\UxToolkit\Form\DataTransformer\PhoneNumberTransformer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class PhoneType extends AbstractType
{
    public function getParent(): string
    {
        return TelType::class;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->addViewTransformer(new PhoneNumberTransformer($options['region']));
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'region' => null,
        ]);

        $resolver->setAllowedTypes('region', ['null', 'string']);
    }

    public function getBlockPrefix(): string
    {
        return 'e9li_phone';
    }
}
