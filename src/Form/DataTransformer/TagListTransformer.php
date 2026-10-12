<?php

namespace E9li\UxToolkit\Form\DataTransformer;

use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

/**
 * Converts between a list of tags (model data) and the separator-joined
 * string the tag input control submits.
 *
 * @implements DataTransformerInterface<list<string>, string>
 */
final class TagListTransformer implements DataTransformerInterface
{
    public function __construct(
        private readonly string $separator = ',',
    ) {
        if ('' === $separator) {
            throw new \InvalidArgumentException('The tag separator must not be empty.');
        }
    }

    /**
     * @param list<string>|null $value
     */
    public function transform(mixed $value): string
    {
        if (null === $value) {
            return '';
        }
        if (!\is_array($value)) {
            throw new TransformationFailedException('Expected an array of tags.');
        }

        return implode($this->separator, array_map(
            static fn (mixed $tag): string => \is_scalar($tag) ? trim((string) $tag) : throw new TransformationFailedException('Tags must be scalar values.'),
            $value,
        ));
    }

    /**
     * @return list<string>
     */
    public function reverseTransform(mixed $value): array
    {
        if (null === $value || '' === $value) {
            return [];
        }
        if (!\is_string($value)) {
            throw new TransformationFailedException('Expected a separator-joined tag string.');
        }

        $tags = [];
        foreach (explode($this->separator, $value) as $tag) {
            $tag = trim($tag);
            if ('' !== $tag && !\in_array($tag, $tags, true)) {
                $tags[] = $tag;
            }
        }

        return $tags;
    }
}
