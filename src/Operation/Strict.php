<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;
use loophp\iterators\IterableIteratorAggregate;
use loophp\iterators\TypedIterableAggregate;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Strict extends AbstractOperation
{
    /**
     * @return Closure(callable(mixed): string|null): (Closure(iterable<TKey, T>): Generator<TKey, T>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param callable(mixed): string|null $callback
             *
             * @return Closure(iterable<TKey, T>): Generator<TKey, T>
             */
            static fn (?callable $callback = null): Closure
/**
 * @return Generator<TKey, T>
 */ => static fn (iterable $iterator): Generator => new TypedIterableAggregate(new IterableIteratorAggregate($iterator)->getIterator(), $callback)->getIterator();
    }
}
