<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;

use function in_array;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Compact extends AbstractOperation
{
    /**
     * @var array{0: null, 1: array<mixed>, 2: int, 3: bool, 4: string}
     */
    public const VALUES = [null, [], 0, false, ''];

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
                $filterCallback =
                    /**
                     * @param non-empty-array<array-key, (null|array|int|bool|string|T)> $values
                     */
                    static fn (array $values): Closure =>
                        /**
                         * @param T $value
                         */
                        static fn (mixed $value): bool => !in_array($value, $values, true);

                return (new Filter())()(
                    $filterCallback(
                        [] === $values ?
                            self::VALUES :
                            $values
                    )
                );
            };
    }
}
