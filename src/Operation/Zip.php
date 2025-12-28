<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;
use loophp\iterators\MultipleIterableAggregate;
use MultipleIterator;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Zip extends AbstractOperation
{
    /**
     * @template UKey
     * @template U
     *
     * @return Closure(iterable<UKey, U> ...): (Closure(iterable<TKey, T>): Generator<list<TKey|UKey|null>, list<T|U|null>>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param iterable<UKey, U> ...$iterables
             *
             * @return Closure(iterable<TKey, T>): Generator<list<TKey|UKey|null>, list<T|U|null>>
             */
            static fn (iterable ...$iterables): Closure =>
                /**
                 * @param iterable<TKey, T> $iterable
                 *
                 * @return Generator<list<TKey|UKey|null>, list<T|U|null>>
                 */
                static function (iterable $iterable) use ($iterables): Generator {
                    foreach (new MultipleIterableAggregate([$iterable, ...array_values($iterables)], MultipleIterator::MIT_NEED_ANY) as $key => $value) {
                        yield array_values($key) => array_values($value);
                    }
                };
    }
}
