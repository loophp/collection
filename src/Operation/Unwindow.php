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
final class Unwindow extends AbstractOperation
{
    /**
     * @return Closure(iterable<TKey, list<T>>): Generator<TKey, T|null>
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param iterable<TKey, list<T>> $iterable
             *
             * @return Generator<TKey, T|null>
             */
            static function (iterable $iterable): Generator {
                foreach ($iterable as $key => $window) {
                    yield $key => [] === $window ? null : $window[array_key_last($window)];
                }
            };
    }
}
