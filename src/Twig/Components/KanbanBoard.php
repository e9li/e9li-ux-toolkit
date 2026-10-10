<?php

namespace E9li\UxToolkit\Twig\Components;

use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveArg;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

/**
 * @phpstan-type Card array{id: string, title: string, body?: string}
 * @phpstan-type Column array{id: string, title: string, cards: list<Card>}
 */
#[AsLiveComponent('e9li:Kanban', template: '@e9li/components/Kanban.html.twig')]
final class KanbanBoard
{
    use DefaultActionTrait;

    /** @var list<Column> */
    #[LiveProp(writable: true)]
    public array $columns = [];

    #[LiveAction]
    public function move(#[LiveArg] string $id, #[LiveArg] string $to, #[LiveArg] int $index): void
    {
        $card = null;
        foreach ($this->columns as &$column) {
            foreach ($column['cards'] as $i => $candidate) {
                if ($candidate['id'] === $id) {
                    $card = $candidate;
                    array_splice($column['cards'], $i, 1);
                    break 2;
                }
            }
        }
        unset($column);
        if (null === $card) {
            return;
        }
        foreach ($this->columns as &$column) {
            if ($column['id'] !== $to) {
                continue;
            }
            $index = max(0, min($index, \count($column['cards'])));
            array_splice($column['cards'], $index, 0, [$card]);
            break;
        }
    }
}
