<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;
use Stringable;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Implode extends AbstractOperation
{
    /**
     * @return Closure(string): (Closure(iterable<TKey, T>): Generator<int, string>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @return Closure(iterable<TKey, T>): Generator<int, string>
             */
            static fn (string $glue): Closure =>
                /**
                 * @param iterable<TKey, T> $iterable
                 *
                 * @return Generator<int, string>
                 */
                static function (iterable $iterable) use ($glue): Generator {
                    /** @var list<string> $parts */
                    $parts = [];

                    foreach ($iterable as $item) {
                        /** @var string|Stringable $item */
                        $parts[] = (string) $item;
                    }

                    yield implode($glue, $parts);
                };
    }
}
