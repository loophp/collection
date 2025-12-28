<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;
use loophp\iterators\IterableIteratorAggregate;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Flatten extends AbstractOperation
{
    /**
     * @return Closure(int): (Closure(iterable<TKey, T>): Generator<mixed, mixed>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @return Closure(iterable<TKey, T>): Generator<mixed, mixed>
             */
            static fn (int $depth): Closure =>
                /**
                 * @param iterable<TKey, T> $iterable
                 */
                static function (iterable $iterable) use ($depth): Generator {
                    foreach ($iterable as $key => $value) {
                        if (!is_iterable($value)) {
                            yield $key => $value;

                            continue;
                        }

                        if (1 !== $depth) {
                            yield from (new Flatten())()($depth - 1)($value);
                        } else {
                            yield from new IterableIteratorAggregate($value);
                        }
                    }
                };
    }
}
