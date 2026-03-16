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
final class Init extends AbstractOperation
{
    /**
     * @return Closure(iterable<TKey, T>): Generator<TKey, T>
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param iterable<TKey, T> $iterable
             *
             * @return Generator<TKey, T>
             */
            static function (iterable $iterable): Generator {
                /** @var array{0: TKey, 1: T}|null $previous */
                $previous = null;

                foreach ($iterable as $key => $value) {
                    if (null !== $previous) {
                        yield $previous[0] => $previous[1];
                    }

                    $previous = [$key, $value];
                }
            };
    }
}
