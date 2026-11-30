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
final class RSample extends AbstractOperation
{
    /**
     * @return Closure(float): (Closure(iterable<TKey, T>): Generator<TKey, T>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @return Closure(iterable<TKey, T>): Generator<TKey, T>
             */
            static function (float $probability): Closure {
                $max = mt_getrandmax();

                $filter = (new Filter())()(
                    static fn (): bool => (random_int(0, $max) / $max) < $probability
                );

                // Point free style.
                return $filter;
            };
    }
}
