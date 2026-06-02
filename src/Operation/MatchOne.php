<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;
use loophp\collection\Utils\CallbacksArrayReducer;

use function count;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class MatchOne extends AbstractOperation
{
    /**
     * @return Closure((callable(T, TKey, iterable<TKey, T>): bool) ...): (Closure((callable(T, TKey, iterable<TKey, T>): bool) ...): (Closure(iterable<TKey, T>): Generator<TKey, bool>))
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param callable(T, TKey, iterable<TKey, T>): bool ...$matchers
             *
             * @return Closure(callable(T, TKey, iterable<TKey, T>): bool ...): Closure(iterable<TKey, T>): Generator<TKey, bool>
             */
            static fn (callable ...$matchers): Closure =>
                /**
                 * @param callable(T, TKey, iterable<TKey, T>): bool ...$callbacks
                 *
                 * @return Closure(iterable<TKey, T>): Generator<TKey, bool>
                 */
                static function (callable ...$callbacks) use ($matchers): Closure {
                    $callback = 1 === count($callbacks) ?
                        $callbacks[0] :
                        CallbacksArrayReducer::or()($callbacks);
                    $matcher = 1 === count($matchers) ?
                        $matchers[0] :
                        CallbacksArrayReducer::or()($matchers);

                    /** @var Closure(iterable<TKey, T>): Generator<TKey, bool> $pipe */
                    $pipe = (new Pipe())()(
                        (new Every())()(
                            /**
                             * @param T $value
                             * @param TKey $key
                             */
                            static fn (int $index, mixed $value, mixed $key, iterable $iterable): bool => $callback($value, $key, $iterable) !== $matcher($value, $key, $iterable)
                        ),
                        (new Map())()(
                            static fn (bool $i): bool => !$i
                        )
                    );

                    // Point free style.
                    return $pipe;
                };
    }
}
