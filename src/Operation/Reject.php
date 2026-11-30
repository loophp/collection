<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;
use loophp\collection\Utils\CallbacksArrayReducer;
use loophp\iterators\FilterIterableAggregate;

use function count;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Reject extends AbstractOperation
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
            static function (callable ...$callbacks): Closure {
                $count = count($callbacks);

                if (0 === $count) {
                    $callback
                        /**
                         * @param T $value
                         */
                        = static fn (mixed $value): bool => !(bool) $value;
                } elseif (1 === $count) {
                    $inner = $callbacks[0];
                    $callback
                        /**
                         * @param T                 $current
                         * @param TKey              $key
                         * @param iterable<TKey, T> $iterable
                         */
                        = static fn (mixed $current, mixed $key, iterable $iterable): bool => !$inner($current, $key, $iterable);
                } else {
                    $inner = CallbacksArrayReducer::or()($callbacks);
                    $callback
                        /**
                         * @param T                 $current
                         * @param TKey              $key
                         * @param iterable<TKey, T> $iterable
                         */
                        = static fn (mixed $current, mixed $key, iterable $iterable): bool => !$inner($current, $key, $iterable);
                }

                return
                    /**
                     * @param iterable<TKey, T> $iterable
                     *
                     * @return Generator<TKey, T>
                     */
                    static fn (iterable $iterable): Generator => new FilterIterableAggregate($iterable, $callback)->getIterator();
            };
    }
}
