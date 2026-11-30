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
final class Contains extends AbstractOperation
{
    /**
     * @return Closure(array<T>): (Closure(iterable<TKey, T>): Generator<TKey, bool>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param array<T> $values
             *
             * @return Closure(iterable<TKey, T>): Generator<TKey, bool>
             */
            static function (array $values): Closure {
                $set = StrictSet::fromIterable($values);

                return (new MatchOne())()(static fn (): bool => true)(
                    /**
                     * @param T $value
                     */
                    static fn (mixed $value): bool => $set->has($value)
                );
            };
    }
}
