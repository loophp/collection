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
final class ScanLeft1 extends AbstractOperation
{
    /**
     * @template V
     *
     * @return Closure(callable((T|V), T, TKey, iterable<TKey, T>): (T|V)): (Closure(iterable<TKey, T>): Generator<TKey|int, T|V>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param callable((T|V), T, TKey, iterable<TKey, T>): (T|V) $callback
             *
             * @return Closure(iterable<TKey, T>): Generator<TKey|int, T|V>
             */
            static fn (callable $callback): Closure =>
                /**
                 * @param iterable<TKey, T> $iterable
                 *
                 * @return Generator<TKey|int, T|V>
                 */
                static function (iterable $iterable) use ($callback): Generator {
                    /** @var array{0: T|V}|null $carry */
                    $carry = null;

                    foreach ($iterable as $key => $value) {
                        if (null === $carry) {
                            $carry = [$value];

                            yield $value;

                            continue;
                        }

                        $carry = [$callback($carry[0], $value, $key, $iterable)];

                        yield $key => $carry[0];
                    }
                };
    }
}
