<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;
use loophp\collection\Utils\StrictFrequencyMap;

use function count;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Entropy extends AbstractOperation
{
    /**
     * @return Closure(iterable<TKey, T>): Generator<int, int<0,1>|float>
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param iterable<TKey, T> $iterable
             *
             * @return Generator<int, int<0,1>|float>
             */
            static function (iterable $iterable): Generator {
                /** @var StrictFrequencyMap<T> $map */
                $map = new StrictFrequencyMap();
                $n = 0;

                foreach ($iterable as $value) {
                    ++$n;
                    $map->increment($value);

                    $entries = $map->entries();

                    if (1 === $n || 1 === count($entries)) {
                        yield 0;

                        continue;
                    }

                    $entropy = 0.0;

                    foreach ($entries as [$freq, $_]) {
                        $p = (float) $freq / (float) $n;
                        $entropy -= $p * log($p, 2.0) / (1 === $freq ? 1.0 : log((float) $freq, 2.0));
                    }

                    if (0.0 === $entropy) {
                        yield 0;
                    } elseif (1.0 === $entropy) {
                        yield 1;
                    } else {
                        yield $entropy;
                    }
                }
            };
    }
}
