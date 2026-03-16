<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;

use const PHP_EOL;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Unlines extends AbstractOperation
{
    /**
     * @return Closure(iterable<TKey, (T|string)>): Generator<int, string>
     */
    public function __invoke(): Closure
    {
        return (new Implode())()(PHP_EOL);
    }
}
