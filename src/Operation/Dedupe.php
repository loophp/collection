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
 * @template U
 */
final class Dedupe extends AbstractOperation
{
    /**
     * @return Closure(callable(U): (Closure(U): bool)|null): (Closure(callable(T, TKey): U|null): (Closure(iterable<TKey, T>): Generator<TKey, T>))
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param callable(U): (Closure(U): bool)|null $comparatorCallback
             *
             * @return Closure(callable(T, TKey): U|null): Closure(iterable<TKey, T>): Generator<TKey, T>
             */
            static fn (?callable $comparatorCallback = null): Closure
/**
 * @param callable(T, TKey): U|null $accessorCallback
 *
 * @return Closure(iterable<TKey, T>): Generator<TKey, T>
 */ => static fn (?callable $accessorCallback = null): Closure
/**
 * @param iterable<TKey, T> $iterable
 *
 * @return Generator<TKey, T>
 */ => static function (iterable $iterable) use ($comparatorCallback, $accessorCallback): Generator {
    $hasPrevious = false;
    $previous = null;

    if (null === $comparatorCallback) {
        foreach ($iterable as $key => $value) {
            $current = null === $accessorCallback ? $value : $accessorCallback($value, $key);

            if ($hasPrevious && $previous === $current) {
                continue;
            }

            $hasPrevious = true;
            $previous = $current;

            yield $key => $value;
        }

        return;
    }

    foreach ($iterable as $key => $value) {
        /** @var U $current */
        $current = null === $accessorCallback ? $value : $accessorCallback($value, $key);

        if ($hasPrevious) {
            /** @psalm-suppress PossiblyNullArgument */
            if ($comparatorCallback($previous)($current)) {
                continue;
            }
        }

        $hasPrevious = true;
        $previous = $current;

        yield $key => $value;
    }
};
    }
}
