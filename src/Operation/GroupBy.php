<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class GroupBy extends AbstractOperation
{
    /**
     * @return Closure(callable(T, TKey): array-key): (Closure(iterable<TKey, T>): Generator<array-key, non-empty-list<T>>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param callable(T, TKey): array-key $callback
             *
             * @return Closure(iterable<TKey, T>): Generator<array-key, non-empty-list<T>>
             */
            static fn (callable $callback): Closure =>
                /**
                 * @param iterable<TKey, T> $iterable
                 *
                 * @return Generator<array-key, non-empty-list<T>>
                 */
                static function (iterable $iterable) use ($callback): Generator {
                    /** @var array<array-key, non-empty-list<T>> $groups */
                    $groups = [];

                    foreach ($iterable as $key => $value) {
                        $groups[$callback($value, $key)][] = $value;
                    }

                    yield from $groups;
                };
    }
}
