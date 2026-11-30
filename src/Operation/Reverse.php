<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;

use function count;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Reverse extends AbstractOperation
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
                /** @var list<array{0: TKey, 1: T}> $stack */
                $stack = [];

                foreach ($iterable as $key => $value) {
                    $stack[] = [$key, $value];
                }

                for ($i = count($stack) - 1; 0 <= $i; --$i) {
                    yield $stack[$i][0] => $stack[$i][1];
                }
            };
    }
}
