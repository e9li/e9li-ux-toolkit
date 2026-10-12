<?php

namespace E9li\UxToolkit\Form\DataTransformer;

use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

/**
 * Sanitizes submitted rich text. Uses HTMLPurifier when it is installed and
 * falls back to strip_tags() with the allowed tag list otherwise.
 *
 * @implements DataTransformerInterface<string, string>
 */
final class RichTextSanitizerTransformer implements DataTransformerInterface
{
    /** @var list<string> */
    public const DEFAULT_ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'ul', 'ol', 'li',
        'a', 'span', 'blockquote', 'code', 'pre', 'h2', 'h3', 'h4',
    ];

    /**
     * @param list<string> $allowedTags
     */
    public function __construct(
        private readonly array $allowedTags = self::DEFAULT_ALLOWED_TAGS,
    ) {
    }

    public function transform(mixed $value): string
    {
        if (null === $value) {
            return '';
        }
        if (!\is_string($value)) {
            throw new TransformationFailedException('Expected a string of HTML.');
        }

        return $value;
    }

    public function reverseTransform(mixed $value): string
    {
        if (null === $value) {
            return '';
        }
        if (!\is_string($value)) {
            throw new TransformationFailedException('Expected a string of HTML.');
        }

        $value = trim($value);
        if ('' === $value) {
            return '';
        }

        if (class_exists(\HTMLPurifier::class)) {
            $config = \HTMLPurifier_Config::createDefault();
            $config->set('HTML.Allowed', implode(',', $this->allowedTags));
            $config->set('Cache.SerializerPath', sys_get_temp_dir());

            return (new \HTMLPurifier($config))->purify($value);
        }

        // strip_tags() keeps the body of <script>/<style> blocks; drop them first.
        $value = preg_replace('#<(script|style)\b[^>]*>.*?</\1\s*>#is', '', $value) ?? $value;

        $allowed = '<'.implode('><', $this->allowedTags).'>';

        return strip_tags($value, $allowed);
    }
}
