<?php

namespace PressGang\Quartermaster\Tests;

use PHPUnit\Framework\TestCase;
use PressGang\Quartermaster\Quartermaster;

/**
 * Post ID list helpers accept post objects and collections as well as IDs.
 */
final class PostIdListTest extends TestCase
{
    /**
     * A stand-in for WP_Post / Timber\Post: both expose a public `ID`.
     */
    private function post(int $id): object
    {
        return (object) ['ID' => $id];
    }

    /**
     * A collection that fails if iterated, like a Timber collection whose iterator
     * changes WordPress's loop state.
     *
     * @param array<int, mixed> $items
     */
    private function collection(array $items): \ArrayObject
    {
        return new class ($items) extends \ArrayObject {
            public function getIterator(): \Iterator
            {
                throw new \LogicException('The collection must not be iterated.');
            }
        };
    }

    public function testWhereInIdsAcceptsPostObjectsInOrder(): void
    {
        $args = Quartermaster::prepare()
            ->whereInIds([$this->post(7), 3, '5', $this->post(1)])
            ->toArgs();

        self::assertSame([7, 3, 5, 1], $args['post__in']);
    }

    public function testWhereInIdsReadsCollectionsWithoutIteratingThem(): void
    {
        $args = Quartermaster::prepare()
            ->whereInIds($this->collection([$this->post(4), null, $this->post(2)]), allowEmpty: true)
            ->toArgs();

        self::assertSame([4, 2], $args['post__in']);
    }

    public function testWhereInIdsAcceptsOtherIterables(): void
    {
        $ids = (function (): \Generator {
            yield $this->post(9);
            yield 8;
        })();

        $args = Quartermaster::prepare()->whereInIds($ids)->toArgs();

        self::assertSame([9, 8], $args['post__in']);
    }

    public function testWhereInIdsDropsObjectsWithoutAnId(): void
    {
        $args = Quartermaster::prepare()
            ->whereInIds([new \stdClass(), (object) ['ID' => 'x']], allowEmpty: true)
            ->toArgs();

        self::assertSame([0], $args['post__in']);
    }

    public function testExcludeIdsAcceptsPostObjects(): void
    {
        $args = Quartermaster::prepare()
            ->excludeIds($this->collection([$this->post(3), $this->post(6)]))
            ->toArgs();

        self::assertSame([3, 6], $args['post__not_in']);
    }

    public function testWhereParentInAcceptsPostObjects(): void
    {
        $args = Quartermaster::prepare()
            ->whereParentIn([$this->post(11), 12])
            ->toArgs();

        self::assertSame([11, 12], $args['post_parent__in']);
    }
}
