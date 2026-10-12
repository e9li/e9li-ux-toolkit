<?php

namespace E9li\UxToolkit\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * File input rendered as the e9li drop zone. Accepts the "accept" option as
 * a string or a list of MIME types / extensions, which is forwarded to the
 * control. Validation belongs in "constraints" (File, All, Image).
 */
final class FileUploadType extends AbstractType
{
    public function getParent(): string
    {
        return FileType::class;
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $accept = $options['accept'];
        $view->vars['accept'] = \is_array($accept) ? implode(',', $accept) : $accept;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'accept' => null,
        ]);

        $resolver->setAllowedTypes('accept', ['null', 'string', 'string[]']);
    }

    public function getBlockPrefix(): string
    {
        return 'e9li_file_upload';
    }
}
