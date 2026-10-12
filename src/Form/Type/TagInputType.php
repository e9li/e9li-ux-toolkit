<?php

namespace E9li\UxToolkit\Form\Type;

use E9li\UxToolkit\Form\DataTransformer\TagListTransformer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Tag editor backed by the e9li TagInput control. The model data is a
 * list<string>; the control submits a separator-joined string.
 */
final class TagInputType extends AbstractType
{
    public function getParent(): string
    {
        return TextType::class;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->addViewTransformer(new TagListTransformer($options['separator']));
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars['separator'] = $options['separator'];
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'separator' => ',',
        ]);

        $resolver->setAllowedTypes('separator', 'string');
        $resolver->setAllowedValues('separator', static fn (string $separator): bool => '' !== $separator);
    }

    public function getBlockPrefix(): string
    {
        return 'e9li_tag_input';
    }
}
