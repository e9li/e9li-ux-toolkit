<?php

namespace E9li\UxToolkit\Tests\Form\Type;

use E9li\UxToolkit\Form\Type\FileUploadType;
use E9li\UxToolkit\Tests\Form\FormTypeTestCase;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class FileUploadTypeTest extends FormTypeTestCase
{
    public function testSubmitFile(): void
    {
        $form = $this->factory->create(FileUploadType::class);
        $form->submit(new UploadedFile(__FILE__, 'document.txt', 'text/plain', null, true));

        self::assertTrue($form->isSynchronized());
        self::assertTrue($form->isValid(), (string) $form->getErrors(true, false));
        self::assertInstanceOf(UploadedFile::class, $form->getData());
    }

    public function testAcceptOptionExposedToView(): void
    {
        $form = $this->factory->create(FileUploadType::class, null, ['accept' => ['image/png', 'image/jpeg']]);

        self::assertSame('image/png,image/jpeg', $form->createView()->vars['accept']);
    }

    public function testMultipleOption(): void
    {
        $form = $this->factory->create(FileUploadType::class, null, ['multiple' => true]);
        $view = $form->createView();

        self::assertArrayHasKey('multiple', $view->vars['attr']);
    }
}
