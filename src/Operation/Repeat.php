<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;

/**
 * @immutable
 *
 * @template T
 */
final class Repeat extends AbstractOperation
{
    /**
     * @return Closure(T): (Closure(int): (Closure(): Generator<int, T>))
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param T $value
             *
             * @return Closure(int): Closure(): Generator<int, T>
             */
            static fn (mixed $value): Closure =>
                /**
                 * @return Closure(): Generator<int, T>
                 */
                static fn (int $times = -1): Closure =>
                    /**
                     * @return Generator<int, T>
                     */
                    static function () use ($value, $times): Generator {
                        if (-1 === $times) {
                            while (true) {
                                yield $value;
                            }
                        }

                        for ($i = 0; $i < $times; ++$i) {
                            yield $value;
                        }
                    };
    }
}
