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
final class Intersect extends AbstractOperation
{
    /**
     * @return Closure(array<T>): (Closure(iterable<TKey, T>): Generator<TKey, T>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param array<T> $values
             *
             * @return Closure(iterable<TKey, T>): Generator<TKey, T>
             */
            static function (array $values): Closure {
                $set = StrictSet::fromIterable($values);

                return (new Filter())()(
                    /**
                     * @param T $value
                     */
                    static fn (mixed $value): bool => $set->has($value)
                );
            };
    }
}
