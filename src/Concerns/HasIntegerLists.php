<?php

namespace PressGang\Quartermaster\Concerns;

/**
 * Integer list normalization for ID-based query helpers.
 */
trait HasIntegerLists
{
    /**
     * Normalize a mixed list into integer IDs.
     *
     * Accepts integers and integer-like scalar values; invalid values are removed.
     *
     * @param array<int, mixed> $values
     * @return array<int, int>
     */
    protected function normalizeIntList(array $values): array
    {
        $normalized = [];

        foreach ($values as $value) {
            if (filter_var($value, FILTER_VALIDATE_INT) === false) {
                continue;
            }

            $normalized[] = (int) $value;
        }

        return array_values($normalized);
    }

    /**
     * Normalize a list of post IDs or post objects into integer IDs.
     *
     * Accepts what themes usually hold: IDs, `WP_Post` and `Timber\Post` objects (or any object
     * with an `ID` property), as an array or a collection such as Timber's `PostArrayObject`.
     * Order is kept; invalid values are removed.
     *
     * An `ArrayObject` is read with `getArrayCopy()` rather than iterated: iterating a Timber
     * collection calls `Post::setup()` on each post, which changes WordPress's global loop state.
     *
     * @param iterable<mixed> $values
     * @return array<int, int>
     */
    protected function normalizePostIdList(iterable $values): array
    {
        $values = match (true) {
            $values instanceof \ArrayObject => $values->getArrayCopy(),
            $values instanceof \Traversable => iterator_to_array($values, false),
            default => $values,
        };

        return $this->normalizeIntList(array_map(
            static fn (mixed $value): mixed => is_object($value) && isset($value->ID) ? $value->ID : $value,
            $values
        ));
    }
}
