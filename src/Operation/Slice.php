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
final class Slice extends AbstractOperation
{
    /**
     * @return Closure(int): (Closure(int=): (Closure(iterable<TKey, T>): Generator<TKey, T>))
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @return Closure(int=): Closure(iterable<TKey, T>): Generator<TKey, T>
             */
            static fn (int $offset): Closure =>
                /**
                 * @return Closure(iterable<TKey, T>): Generator<TKey, T>
                 */
                static fn (int $length = -1): Closure => (new Limit())()($length)($offset);
    }
}
