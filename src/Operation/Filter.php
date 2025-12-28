<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;
use loophp\collection\Utils\CallbacksArrayReducer;
use loophp\iterators\FilterIterableAggregate;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Filter extends AbstractOperation
{
    /**
     * @return Closure((callable(T, TKey, iterable<TKey, T>): bool) ...): (Closure(iterable<TKey, T>): Generator<TKey, T>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param callable(T, TKey, iterable<TKey, T>): bool ...$callbacks
             *
             * @return Closure(iterable<TKey, T>): Generator<TKey, T>
             */
            static fn (callable ...$callbacks): Closure =>
                /**
                 * @param iterable<TKey, T> $iterable
                 *
                 * @return Generator<TKey, T>
                 */
                static function (iterable $iterable) use ($callbacks): Generator {
                    if ([] === $callbacks) {
                        $callback =
                            /**
                             * @param T $value
                             */
                            static fn (mixed $value): bool => (bool) $value;
                    } else {
                        $reducer = CallbacksArrayReducer::or()($callbacks);
                        $callback =
                            /**
                             * @param T $value
                             * @param TKey $key
                             * @param iterable<TKey, T> $iterable
                             */
                            static fn (mixed $value, mixed $key, iterable $iterable): bool => $reducer($value, $key, $iterable);
                    }

                    yield from new FilterIterableAggregate($iterable, $callback);
                };
    }
}
