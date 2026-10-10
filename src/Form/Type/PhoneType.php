<?php

namespace E9li\UxToolkit\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TelType;

final class PhoneType extends AbstractType
{
    public function getParent(): string
    {
        return TelType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'e9li_phone';
    }
}
