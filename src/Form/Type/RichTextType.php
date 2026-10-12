<?php

namespace E9li\UxToolkit\Form\Type;

use E9li\UxToolkit\Form\DataTransformer\RichTextSanitizerTransformer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class RichTextType extends AbstractType
{
    public function getParent(): string
    {
        return TextareaType::class;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if ($options['purify']) {
            $builder->addViewTransformer(new RichTextSanitizerTransformer($options['allowed_tags']));
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'purify' => true,
            'allowed_tags' => RichTextSanitizerTransformer::DEFAULT_ALLOWED_TAGS,
        ]);

        $resolver->setAllowedTypes('purify', 'bool');
        $resolver->setAllowedTypes('allowed_tags', 'string[]');
    }

    public function getBlockPrefix(): string
    {
        return 'e9li_richtext';
    }
}
