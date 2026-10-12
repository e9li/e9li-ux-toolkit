<?php

namespace E9li\UxToolkit\Form\DataTransformer;

use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

/**
 * Normalizes a phone number towards E.164: strips formatting characters,
 * converts a leading "00" to "+", and expands a national number with a
 * leading "0" to the country dial code of the configured region.
 *
 * This is a lightweight normalizer. Install giggsey/libphonenumber-for-php
 * and write your own transformer when you need full number validation.
 *
 * @implements DataTransformerInterface<string, string>
 */
final class PhoneNumberTransformer implements DataTransformerInterface
{
    private const DIAL_CODES = [
        'CH' => '41', 'LI' => '423', 'DE' => '49', 'AT' => '43', 'FR' => '33',
        'IT' => '39', 'GB' => '44', 'US' => '1', 'CA' => '1', 'ES' => '34',
        'PT' => '351', 'NL' => '31', 'BE' => '32', 'LU' => '352', 'PL' => '48',
        'CZ' => '420', 'SE' => '46', 'NO' => '47', 'DK' => '45', 'FI' => '358',
        'IE' => '353', 'GR' => '30', 'JP' => '81', 'AU' => '61', 'NZ' => '64',
    ];

    public function __construct(
        private readonly ?string $region = null,
    ) {
    }

    public function transform(mixed $value): string
    {
        if (null === $value) {
            return '';
        }
        if (!\is_string($value)) {
            throw new TransformationFailedException('Expected a string phone number.');
        }

        return $value;
    }

    public function reverseTransform(mixed $value): string
    {
        if (null === $value) {
            return '';
        }
        if (!\is_string($value)) {
            throw new TransformationFailedException('Expected a string phone number.');
        }

        $number = trim($value);
        if ('' === $number) {
            return '';
        }

        $hasPlus = str_starts_with($number, '+');
        $digits = preg_replace('/[^\d]/', '', $number) ?? '';

        if ('' === $digits) {
            return '';
        }

        if ($hasPlus) {
            return '+'.$digits;
        }

        if (str_starts_with($digits, '00') && \strlen($digits) > 2) {
            return '+'.substr($digits, 2);
        }

        if (null !== $this->region && str_starts_with($digits, '0')) {
            $code = self::DIAL_CODES[mb_strtoupper($this->region)] ?? null;
            if (null !== $code) {
                return '+'.$code.substr($digits, 1);
            }
        }

        return $digits;
    }
}
