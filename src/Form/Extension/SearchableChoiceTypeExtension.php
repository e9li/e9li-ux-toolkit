<?php

namespace E9li\UxToolkit\Form\Extension;

use E9li\UxToolkit\Form\Type;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\ChoiceList\View\ChoiceGroupView;
use Symfony\Component\Form\ChoiceList\View\ChoiceView;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Adds the "e9li_searchable" option to ChoiceType.
 *
 * @deprecated since 0.2.0, use E9li\UxToolkit\Form\Type\SearchableChoiceType instead.
 */
class SearchableChoiceTypeExtension extends AbstractTypeExtension
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['e9li_searchable' => false]);
        $resolver->setAllowedTypes('e9li_searchable', 'bool');
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        if ($options['e9li_searchable']) {
            trigger_deprecation('e9li/ux-toolkit', '0.2.0', 'The "e9li_searchable" option is deprecated, use "%s" instead.', Type\SearchableChoiceType::class);
        }

        $view->vars['e9li_searchable'] = $options['e9li_searchable'];
        if ($options['e9li_searchable'] || \in_array('e9li_searchable_choice', $view->vars['block_prefixes'], true)) {
            // Keep the original, grouped variables for apps using a different theme.
            $choices = [];
            foreach ([$view->vars['preferred_choices'], $view->vars['choices']] as $group) {
                foreach (self::flatten($group) as $choice) {
                    $choices[$choice->value] = $choice;
                }
            }
            $view->vars['e9li_choices'] = array_values($choices);
        }
    }

    /** @return \Generator<int, ChoiceView> */
    private static function flatten(array $choices): \Generator
    {
        foreach ($choices as $choice) {
            if ($choice instanceof ChoiceGroupView) {
                yield from self::flatten($choice->choices);
            } else {
                yield $choice;
            }
        }
    }

    public static function getExtendedTypes(): iterable
    {
        return [ChoiceType::class];
    }
}
