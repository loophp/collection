<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;

use function is_int;

use const INF;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Range extends AbstractOperation
{
    /**
     * @return Closure(int|float=): (Closure(int|float=): (Closure(int|float=): (Closure(): Generator<int, int|float>)))
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @return Closure(int|float=): Closure(int|float=): Closure(): Generator<int, int|float>
             */
            static fn (float|int $start = 0.0): Closure =>
                /**
                 * @return Closure(int|float=): Closure(): Generator<int, int|float>
                 */
                static fn (float|int $end = INF): Closure =>
                    /**
                     * @return Closure(): Generator<int, int|float>
                     */
                    static fn (float|int $step = 1.0): Closure =>
                        /**
                         * @return Generator<int, int|float>
                         */
                        static function () use ($start, $end, $step): Generator {
                            if (is_int($start) && is_int($step)) {
                                for ($current = $start; (float) $current < (float) $end; $current += $step) {
                                    yield $current;
                                }

                                return;
                            }

                            for ($current = (float) $start; (float) $end > $current; $current += (float) $step) {
                                yield $current;
                            }
                        };
    }
}
