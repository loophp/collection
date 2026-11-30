<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;
use loophp\collection\Utils\StrictSet;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Duplicate extends AbstractOperation
{
    /**
     * @template U
     *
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
    if (null === $comparatorCallback) {
        $seen = new StrictSet();

        $predicate = null === $accessorCallback
            ? static fn (mixed $value): bool => !$seen->add($value)
            :
            /**
             * @param T    $value
             * @param TKey $key
             */
            static fn (mixed $value, mixed $key): bool => !$seen->add($accessorCallback($value, $key));

        return (new Filter())()($predicate)($iterable);
    }

    /** @var list<U> $seen */
    $seen = [];

    $predicate =
        /**
         * @param T    $value
         * @param TKey $key
         */
        static function (mixed $value, mixed $key) use ($comparatorCallback, $accessorCallback, &$seen): bool {
            /** @var U $accessed */
            $accessed = null === $accessorCallback ? $value : $accessorCallback($value, $key);
            $comparator = $comparatorCallback($accessed);

            foreach ($seen as $item) {
                if ($comparator($item)) {
                    return true;
                }
            }

            $seen[] = $accessed;

            return false;
        };

    return (new Filter())()($predicate)($iterable);
};
    }
}
