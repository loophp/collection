<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;
use loophp\collection\Utils\StrictSet;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class IntersectKeys extends AbstractOperation
{
    /**
     * @return Closure(array<TKey>): (Closure(iterable<TKey, T>): Generator<TKey, T>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param array<TKey> $keys
             *
             * @return Closure(iterable<TKey, T>): Generator<TKey, T>
             */
            static function (array $keys): Closure {
                $set = StrictSet::fromIterable($keys);

                return (new Filter())()(
                    /**
                     * @param T    $value
                     * @param TKey $key
                     */
                    static fn (mixed $value, mixed $key): bool => $set->has($key)
                );
            };
    }
}
