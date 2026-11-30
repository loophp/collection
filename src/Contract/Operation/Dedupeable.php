<?php

declare(strict_types=1);

namespace loophp\collection\Contract\Operation;

use Closure;
use loophp\collection\Contract\Collection;

/**
 * @template TKey
 * @template T
 */
interface Dedupeable
{
    /**
     * Remove consecutive duplicated values from a collection, preserving keys.
     * Unlike `distinct`, only adjacent duplicates are removed, allowing O(1) memory
     * usage and compatibility with infinite collections.
     *
     * The operation has 2 optional parameters that allow you to customize precisely
     * how values are accessed and compared to each other.
     *
     * The first parameter is the comparator. This is a curried function which takes
     * first the previous value, then the current value and then returns a boolean.
     *
     * The second parameter is the accessor. This binary function takes the value and the key
     * of the current iterated value and then returns the value to compare.
     * This is useful when you want to compare objects.
     *
     * @see https://loophp-collection.readthedocs.io/en/stable/pages/api.html#dedupe
     *
     * @template U
     *
     * @param callable(U): (Closure(U): bool)|null $comparatorCallback
     * @param callable(T, TKey): U|null             $accessorCallback
     *
     * @return Collection<TKey, T>
     */
    public function dedupe(?callable $comparatorCallback = null, ?callable $accessorCallback = null): Collection;
}
