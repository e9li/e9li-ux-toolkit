<?php

namespace E9li\UxToolkit\Twig\Component;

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
        $destination = array_search($to, array_column($this->columns, 'id'), true);
        if (false === $destination) {
            return;
        }

        foreach ($this->columns as $source => $column) {
            $position = array_search($id, array_column($column['cards'], 'id'), true);
            if (false === $position) {
                continue;
            }

            $moved = array_splice($this->columns[$source]['cards'], $position, 1);
            $index = max(0, min($index, \count($this->columns[$destination]['cards'])));
            array_splice($this->columns[$destination]['cards'], $index, 0, $moved);

            return;
        }
    }
}
