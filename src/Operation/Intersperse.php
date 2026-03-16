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
final class Intersperse extends AbstractOperation
{
    /**
     * @return Closure(T): (Closure(int): (Closure(int): (Closure(iterable<TKey, T>): Generator<int|TKey, T>)))
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param T $element
             *
             * @return Closure(int): Closure(int): Closure(iterable<TKey, T>): Generator<int|TKey, T>
             */
            static fn (mixed $element): Closure =>
                /**
                 * @return Closure(int): Closure(iterable<TKey, T>): Generator<int|TKey, T>
                 */
                static fn (int $atEvery): Closure =>
                    /**
                     * @return Closure(iterable<TKey, T>): Generator<int|TKey, T>
                     */
                    static fn (int $startAt): Closure =>
                        /**
                         * @param iterable<TKey, T> $iterable
                         *
                         * @return Generator<int|TKey, T>
                         */
                        static function (iterable $iterable) use ($element, $atEvery, $startAt): Generator {
                            $index = 0;

                            foreach ($iterable as $key => $value) {
                                if ($index >= $startAt && 0 === ($index - $startAt) % $atEvery) {
                                    yield $element;
                                }

                                yield $key => $value;
                                ++$index;
                            }
                        };
    }
}
