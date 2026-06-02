<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;

use function array_shift;
use function count;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Window extends AbstractOperation
{
    /**
     * @return Closure(int): (Closure(iterable<TKey, T>): Generator<TKey|int, list<T>>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @return Closure(iterable<TKey, T>): Generator<TKey|int, list<T>>
             */
            static fn (int $size): Closure =>
                /**
                 * @param iterable<TKey, T> $iterable
                 *
                 * @return Generator<TKey|int, list<T>>
                 */
                static function (iterable $iterable) use ($size): Generator {
                    if (-1 > $size) {
                        foreach ($iterable as $key => $_) {
                            yield $key => [];
                        }

                        return;
                    }

                    if (-1 === $size) {
                        /** @var list<T> $stack */
                        $stack = [];

                        foreach ($iterable as $key => $value) {
                            $stack[] = $value;

                            yield $key => $stack;
                        }

                        return;
                    }

                    if (0 === $size) {
                        foreach ($iterable as $key => $value) {
                            yield $key => [$value];
                        }

                        return;
                    }

                    $maxLength = $size + 1;
                    /** @var list<T> $stack */
                    $stack = [];

                    foreach ($iterable as $key => $value) {
                        $stack[] = $value;

                        if (count($stack) > $maxLength) {
                            array_shift($stack);
                        }

                        yield $key => $stack;
                    }
                };
    }
}
