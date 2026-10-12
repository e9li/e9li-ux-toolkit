<?php

namespace E9li\UxToolkit\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;

/**
 * A checkbox rendered as the e9li Switch control. Same data semantics as
 * CheckboxType: the model value is a bool.
 */
final class SwitchType extends AbstractType
{
    public function getParent(): string
    {
        return CheckboxType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'e9li_switch';
    }
}
