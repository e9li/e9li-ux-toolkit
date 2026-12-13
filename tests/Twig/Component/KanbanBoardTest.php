<?php

namespace E9li\UxToolkit\Tests\Twig\Component;

use E9li\UxToolkit\Twig\Component\KanbanBoard;
use PHPUnit\Framework\TestCase;

final class KanbanBoardTest extends TestCase
{
    private const COLUMNS = [
        ['id' => 'open', 'title' => 'Open', 'cards' => [
            ['id' => 'a', 'title' => 'A', 'body' => 'Details'],
            ['id' => 'b', 'title' => 'B'],
        ]],
        ['id' => 'done', 'title' => 'Done', 'cards' => []],
    ];

    public function testUnknownDestinationOrCardLeavesBoardIntact(): void
    {
        $board = new KanbanBoard();
        $board->columns = self::COLUMNS;
        $board->move('a', 'missing', 0);
        $board->move('missing', 'done', 0);

        self::assertSame(self::COLUMNS, $board->columns);
    }

    public function testReorderThenMovePreservesCardDataAndClampsIndex(): void
    {
        $board = new KanbanBoard();
        $board->columns = self::COLUMNS;
        $board->move('a', 'open', 20);
        self::assertSame(['b', 'a'], array_column($board->columns[0]['cards'], 'id'));

        $board->move('b', 'done', 0);
        $board->move('a', 'done', -1);
        self::assertSame([], $board->columns[0]['cards']);
        self::assertSame(self::COLUMNS[0]['cards'], $board->columns[1]['cards']);
    }
}
