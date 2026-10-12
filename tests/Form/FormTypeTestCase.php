<?php

namespace E9li\UxToolkit\Tests\Form;

use E9li\UxToolkit\Form\Extension\FormTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\HttpFoundation\HttpFoundationExtension;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\PreloadedExtension;
use Symfony\Component\Form\Test\TypeTestCase;
use Symfony\Component\Validator\Validation;

abstract class FormTypeTestCase extends TypeTestCase
{
    protected function getExtensions(): array
    {
        return [
            new HttpFoundationExtension(),
            new PreloadedExtension([], [FormType::class => [new FormTypeExtension('md')]]),
            new ValidatorExtension(Validation::createValidator()),
        ];
    }
}
