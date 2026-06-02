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
 * @template UKey
 * @template U
 */
final class Equals extends AbstractOperation
{
    /**
     * @return Closure(iterable<UKey, U>): (Closure(iterable<TKey, T>): Generator<int, bool>)
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param iterable<UKey, U> $other
             *
             * @return Closure(iterable<TKey, T>): Generator<int, bool>
             */
            static fn (iterable $other): Closure =>
                /**
                 * @param iterable<TKey, T> $iterable
                 *
                 * @return Generator<int, bool>
                 */
                static function (iterable $iterable) use ($other): Generator {
                    $otherSet = new StrictSet();
                    $otherCount = 0;

                    foreach ($other as $value) {
                        $otherSet->add($value);
                        ++$otherCount;
                    }

                    $count = 0;

                    foreach ($iterable as $value) {
                        ++$count;

                        if ($count > $otherCount || !$otherSet->has($value)) {
                            yield false;

                            return;
                        }
                    }

                    yield $count === $otherCount;
                };
    }
}
