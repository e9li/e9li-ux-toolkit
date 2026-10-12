<?php

namespace E9li\UxToolkit\Form;

use E9li\UxToolkit\Form\Extension\SearchableChoiceTypeExtension;

trigger_deprecation('e9li/ux-toolkit', '0.2.0', 'The "%s" class is deprecated since 0.2.0, use "%s" or the new "%s" form type instead.', SearchableChoiceExtension::class, SearchableChoiceTypeExtension::class, Type\SearchableChoiceType::class);

/**
 * @deprecated since 0.2.0, use E9li\UxToolkit\Form\Type\SearchableChoiceType instead.
 */
class SearchableChoiceExtension extends SearchableChoiceTypeExtension
{
}
