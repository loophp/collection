<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;

use function array_key_last;
use function is_array;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Last extends AbstractOperation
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
                if (is_array($iterable)) {
                    if ([] === $iterable) {
                        return;
                    }

                    $lastKey = array_key_last($iterable);

                    yield $lastKey => $iterable[$lastKey];

                    return;
                }

                $found = false;
                $lastKey = null;
                $lastValue = null;

                foreach ($iterable as $key => $value) {
                    $lastKey = $key;
                    $lastValue = $value;
                    $found = true;
                }

                if ($found) {
                    /** @var TKey $lastKey */
                    /** @var T $lastValue */
                    yield $lastKey => $lastValue;
                }
            };
    }
}
