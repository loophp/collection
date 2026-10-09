<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;

use function array_slice;
use function count;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Sliding extends AbstractOperation
{
    /**
     * @return Closure(int): (Closure(int): (Closure(iterable<TKey, T>): Generator<int, non-empty-list<T>>))
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @return Closure(int): Closure(iterable<TKey, T>): Generator<int, non-empty-list<T>>
             */
            static fn (int $size): Closure =>
                /**
                 * @return Closure(iterable<TKey, T>): Generator<int, non-empty-list<T>>
                 */
                static fn (int $step = 1): Closure =>
                    /**
                     * @param iterable<TKey, T> $iterable
                     *
                     * @return Generator<int, non-empty-list<T>>
                     */
                    static function (iterable $iterable) use ($size, $step): Generator {
                        if (1 > $size || 1 > $step) {
                            return;
                        }

                        /** @var list<T> $buffer */
                        $buffer = [];
                        $skip = 0;

                        foreach ($iterable as $value) {
                            if (0 < $skip) {
                                --$skip;

                                continue;
                            }

                            $buffer[] = $value;

                            if (count($buffer) < $size) {
                                continue;
                            }

                            yield $buffer;

                            if ($step >= $size) {
                                $buffer = [];
                                $skip = $step - $size;
                            } else {
                                $buffer = array_slice($buffer, $step);
                            }
                        }
                    };
    }
}
