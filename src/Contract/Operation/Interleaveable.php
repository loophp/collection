<?php

declare(strict_types=1);

namespace loophp\collection\Contract\Operation;

use loophp\collection\Contract\Collection;

/**
 * @template TKey
 * @template T
 */
interface Interleaveable
{
    /**
     * Interleave a collection with one or more iterables in round-robin order,
     * preserving keys.
     *
     * When iterables have different lengths, remaining elements from the longer
     * iterables continue to be yielded in round-robin order until all iterables
     * are exhausted.
     *
     * @see https://loophp-collection.readthedocs.io/en/stable/pages/api.html#interleave
     *
     * @template UKey
     * @template U
     *
     * @param iterable<UKey, U> ...$iterables
     *
     * @return Collection<TKey|UKey, T|U>
     */
    public function interleave(iterable ...$iterables): Collection;
}
