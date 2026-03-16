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
final class MapN extends AbstractOperation
{
    /**
     * @return Closure((callable(mixed, mixed, iterable<TKey, T>): mixed) ...): (Closure(iterable<TKey, T>): Generator<mixed, mixed>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param callable(mixed, mixed, iterable<TKey, T>): mixed ...$callbacks
             */
            static fn (callable ...$callbacks): Closure =>
                /**
                 * @param iterable<TKey, T> $iterable
                 *
                 * @return Generator<mixed, mixed>
                 */
                static function (iterable $iterable) use ($callbacks): Generator {
                    foreach ($iterable as $key => $value) {
                        foreach ($callbacks as $callback) {
                            $value = $callback($value, $key, $iterable);
                        }

                        yield $key => $value;
                    }
                };
    }
}
