<?php

namespace App\Form;

use E9li\UxToolkit\Form\Type\ColorPickerType;
use E9li\UxToolkit\Form\Type\DatePickerType;
use E9li\UxToolkit\Form\Type\MoneyType;
use E9li\UxToolkit\Form\Type\OtpType;
use E9li\UxToolkit\Form\Type\PhoneType;
use E9li\UxToolkit\Form\Type\RichTextType;
use E9li\UxToolkit\Form\Type\TimePickerType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\NotBlank;

final class DemoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'constraints' => [new NotBlank()],
                'attr' => ['placeholder' => 'Jane Cooper'],
            ])
            ->add('email', EmailType::class, [
                'required' => false,
                'attr' => ['placeholder' => 'jane@example.com'],
            ])
            ->add('phone', PhoneType::class, ['required' => false])
            ->add('amount', MoneyType::class, ['required' => false, 'currency' => 'CHF'])
            ->add('code', OtpType::class, ['required' => false, 'label' => 'Verification code'])
            ->add('when', DatePickerType::class, ['required' => false, 'label' => 'Date'])
            ->add('time', TimePickerType::class, ['required' => false, 'label' => 'Time'])
            ->add('color', ColorPickerType::class, ['required' => false, 'data' => '#3b82f6'])
            ->add('role', ChoiceType::class, [
                'placeholder' => 'Choose a role',
                'choices' => [
                    'Admin' => 'admin',
                    'Editor' => 'editor',
                    'Viewer' => 'viewer',
                ],
            ])
            ->add('country', ChoiceType::class, [
                'e9li_searchable' => true,
                'placeholder' => 'Search countries',
                'choices' => [
                    'Switzerland' => 'ch',
                    'Germany' => 'de',
                    'France' => 'fr',
                    'Italy' => 'it',
                    'Austria' => 'at',
                ],
            ])
            ->add('bio', TextareaType::class, ['required' => false])
            ->add('notes', RichTextType::class, ['required' => false])
            ->add('attachment', FileType::class, ['required' => false, 'mapped' => false])
            ->add('terms', CheckboxType::class, [
                'label' => 'I accept the terms',
                'constraints' => [new IsTrue(message: 'Accept the terms to continue.')],
            ])
            ->add('save', SubmitType::class, ['label' => 'Save']);
    }
}
