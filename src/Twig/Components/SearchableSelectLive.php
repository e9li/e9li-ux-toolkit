<?php

namespace E9li\UxToolkit\Twig\Components;

use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveArg;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

/**
 * Server-filtered select. Pass options as a list of {value, label} maps.
 * The hidden input keeps the field name so it submits with a normal form.
 */
#[AsLiveComponent('e9li:SearchableSelectLive', template: '@e9li/components/SearchableSelectLive.html.twig')]
final class SearchableSelectLive
{
    use DefaultActionTrait;

    #[LiveProp(writable: true)]
    public string $query = '';

    /** @var list<array{value: string, label: string}> */
    #[LiveProp]
    public array $options = [];

    #[LiveProp(writable: true)]
    public ?string $value = null;

    #[LiveProp]
    public string $name = 'choice';

    #[LiveProp]
    public ?string $label = null;

    #[LiveProp]
    public string $placeholder = 'Search';

    /**
     * @return list<array{value: string, label: string}>
     */
    public function filtered(): array
    {
        $query = mb_strtolower(trim($this->query));
        if ('' === $query) {
            return $this->options;
        }

        return array_values(array_filter(
            $this->options,
            static fn (array $option): bool => str_contains(mb_strtolower($option['label']), $query),
        ));
    }

    #[LiveAction]
    public function choose(#[LiveArg] string $value): void
    {
        $this->value = $value;
        $this->query = '';
    }

    public function selectedLabel(): ?string
    {
        foreach ($this->options as $option) {
            if (($option['value'] ?? null) === $this->value) {
                return $option['label'];
            }
        }

        return null;
    }
}
