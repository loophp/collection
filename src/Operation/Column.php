<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;

use function array_key_exists;
use function is_array;
use function is_int;
use function is_string;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Column extends AbstractOperation
{
    /**
     * @return Closure(mixed): (Closure(iterable<TKey, T>): Generator<int, mixed>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @return Closure(iterable<TKey, T>): Generator<int, mixed>
             */
            static fn (mixed $column): Closure =>
                /**
                 * @param iterable<TKey, T> $iterable
                 *
                 * @return Generator<int, mixed>
                 */
                static function (iterable $iterable) use ($column): Generator {
                    $isArrayKey = is_int($column) || is_string($column);

                    foreach ($iterable as $row) {
                        if (is_array($row)) {
                            if ($isArrayKey && array_key_exists($column, $row)) {
                                yield $row[$column];
                            }

                            continue;
                        }

                        if (!is_iterable($row)) {
                            continue;
                        }

                        foreach ($row as $key => $value) {
                            if ($key === $column) {
                                yield $value;

                                break;
                            }
                        }
                    }
                };
    }
}
