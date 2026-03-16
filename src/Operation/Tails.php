<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;
use loophp\iterators\IterableIteratorAggregate;

use function array_slice;
use function count;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Tails extends AbstractOperation
{
    /**
     * @return Closure(iterable<TKey, T>): Generator<int, list<T>>
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param iterable<TKey, T> $iterable
             *
             * @return Generator<int, list<T>>
             */
            static function (iterable $iterable): Generator {
                $initial = iterator_to_array(
                    (new IterableIteratorAggregate($iterable))->getIterator()
                );

                for ($i = 0, $count = count($initial); $i <= $count; ++$i) {
                    /** @var list<T> $slice */
                    $slice = array_slice($initial, $i);

                    yield $slice;
                }
            };
    }
}
