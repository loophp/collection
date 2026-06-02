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
final class FoldLeft1 extends AbstractOperation
{
    /**
     * @template V
     *
     * @return Closure(callable((T|V), T, TKey, iterable<TKey, T>): V): (Closure(iterable<TKey, T>): Generator<int|TKey, V>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param callable((T|V), T, TKey, iterable<TKey, T>): V $callback
             *
             * @return Closure(iterable<TKey, T>): Generator<int|TKey, V>
             */
            static fn (callable $callback): Closure =>
                /**
                 * @param iterable<TKey, T> $iterable
                 *
                 * @return Generator<int|TKey, V>
                 */
                static function (iterable $iterable) use ($callback): Generator {
                    $initialized = false;
                    $carry = null;
                    $lastKey = 0;

                    foreach ($iterable as $key => $value) {
                        if (false === $initialized) {
                            $carry = $value;
                            $lastKey = 0;
                            $initialized = true;

                            continue;
                        }

                        /** @psalm-suppress PossiblyNullArgument */
                        $carry = $callback($carry, $value, $key, $iterable);
                        $lastKey = $key;
                    }

                    if ($initialized) {
                        /** @var V $carry */
                        yield $lastKey => $carry;
                    }
                };
    }
}
