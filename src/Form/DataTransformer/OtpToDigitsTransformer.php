<?php

namespace E9li\UxToolkit\Form\DataTransformer;

use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

/**
 * Keeps digits only and truncates to the configured OTP length, in both
 * directions. "123 456" and "123456" are the same code.
 *
 * @implements DataTransformerInterface<string, string>
 */
final class OtpToDigitsTransformer implements DataTransformerInterface
{
    public function __construct(
        private readonly int $length = 6,
    ) {
    }

    public function transform(mixed $value): string
    {
        return $this->normalize($value);
    }

    public function reverseTransform(mixed $value): string
    {
        return $this->normalize($value);
    }

    private function normalize(mixed $value): string
    {
        if (null === $value || '' === $value) {
            return '';
        }

        if (!\is_string($value) && !\is_int($value)) {
            throw new TransformationFailedException('Expected a string or integer OTP value.');
        }

        $digits = preg_replace('/\D+/', '', (string) $value) ?? '';

        return mb_substr($digits, 0, $this->length);
    }
}
