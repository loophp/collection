<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;
use loophp\collection\Utils\CallbacksArrayReducer;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Every extends AbstractOperation
{
    /**
     * @return Closure((callable(int, T, TKey, iterable<TKey, T>): bool) ...): (Closure(iterable<TKey, T>): Generator<int, bool>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param callable(int, T, TKey, iterable<TKey, T>): bool ...$predicates
             *
             * @return Closure(iterable<TKey, T>): Generator<int, bool>
             */
            static fn (callable ...$predicates): Closure =>
                /**
                 * @param iterable<TKey, T> $iterable
                 *
                 * @return Generator<int, bool>
                 */
                static function (iterable $iterable) use ($predicates): Generator {
                $predicate = CallbacksArrayReducer::or()($predicates);
                $index = 0;

                foreach ($iterable as $key => $value) {
                    if (false === $predicate($index, $value, $key, $iterable)) {
                        yield $index => false;

                        return;
                    }

                    ++$index;
                }

                yield true;
            };
    }
}
