<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use ArrayIterator;
use Closure;
use Generator;
use Iterator;
use IteratorAggregate;
use loophp\iterators\IterableIteratorAggregate;

use function array_values;
use function is_array;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 * @template UKey
 * @template U
 */
final class Interleave extends AbstractOperation
{
    /**
     * @return Closure(iterable<UKey, U> ...): (Closure(iterable<TKey, T>): Generator<TKey|UKey, T|U>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param iterable<UKey, U> ...$iterables
             *
             * @return Closure(iterable<TKey, T>): Generator<TKey|UKey, T|U>
             */
            static fn (iterable ...$iterables): Closure =>
                /**
                 * @param iterable<TKey, T> $iterable
                 *
                 * @return Generator<TKey|UKey, T|U>
                 *
                 * @psalm-suppress InvalidReturnType
                 */
                static function (iterable $iterable) use ($iterables): Generator {
                    if ([] === $iterables) {
                        yield from $iterable;

                        return;
                    }

                    /** @var array<int, Iterator<TKey|UKey, T|U>> $iterators */
                    $iterators = [];

                    foreach ([$iterable, ...array_values($iterables)] as $source) {
                        $iterator = self::toIterator($source);

                        if ($iterator->valid()) {
                            $iterators[] = $iterator;
                        }
                    }

                    while ([] !== $iterators) {
                        foreach ($iterators as $idx => $iterator) {
                            /** @psalm-suppress InvalidReturnStatement */
                            yield $iterator->key() => $iterator->current();

                            $iterator->next();

                            if (!$iterator->valid()) {
                                unset($iterators[$idx]);
                            }
                        }
                    }
                };
    }

    /**
     * @template K
     * @template V
     *
     * @param iterable<K, V> $source
     *
     * @return Iterator<K, V>
     */
    private static function toIterator(iterable $source): Iterator
    {
        if (is_array($source)) {
            return new ArrayIterator($source);
        }

        while ($source instanceof IteratorAggregate) {
            $source = $source->getIterator();
        }

        if ($source instanceof Generator) {
            return $source;
        }

        if ($source instanceof Iterator) {
            $source->rewind();

            return $source;
        }

        return (new IterableIteratorAggregate($source))->getIterator();
    }
}
