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
final class Inits extends AbstractOperation
{
    /**
     * @return Closure(iterable<TKey, T>): Generator<int, list<array{0: TKey, 1: T}>>
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param iterable<TKey, T> $iterable
             *
             * @return Generator<int, list<array{0: TKey, 1: T}>>
             */
            static function (iterable $iterable): Generator {
                /** @var list<array{0: TKey, 1: T}> $acc */
                $acc = [];

                yield $acc;

                foreach ($iterable as $key => $value) {
                    $acc[] = [$key, $value];

                    yield $acc;
                }
            };
    }
}
