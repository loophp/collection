<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;
use loophp\collection\Utils\StrictFrequencyMap;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Frequency extends AbstractOperation
{
    /**
     * @return Closure(iterable<TKey, T>): Generator<int, T>
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param iterable<TKey, T> $iterable
             *
             * @return Generator<int, T>
             */
            static function (iterable $iterable): Generator {
                /** @var StrictFrequencyMap<T> $map */
                $map = new StrictFrequencyMap();

                foreach ($iterable as $value) {
                    $map->increment($value);
                }

                foreach ($map->entries() as [$frequency, $value]) {
                    yield $frequency => $value;
                }
            };
    }
}
