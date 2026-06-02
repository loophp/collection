<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;

use function array_key_exists;
use function is_array;
use function is_int;
use function is_string;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Get extends AbstractOperation
{
    /**
     * @template V
     *
     * @return Closure(TKey): (Closure(V): (Closure(iterable<TKey, T>): Generator<TKey, T|V>))
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param TKey $keyToGet
             *
             * @return Closure(V): Closure(iterable<TKey, T>): Generator<TKey, T|V>
             */
            static fn (mixed $keyToGet): Closure =>
                /**
                 * @param V $default
                 *
                 * @return Closure(iterable<TKey, T>): Generator<TKey, T|V>
                 */
                static fn (mixed $default): Closure =>
                    /**
                     * @param iterable<TKey, T> $iterable
                     *
                     * @return Generator<TKey, T|V>
                     */
                    static function (iterable $iterable) use ($keyToGet, $default): Generator {
                        if (is_array($iterable) && (is_int($keyToGet) || is_string($keyToGet))) {
                            if (array_key_exists($keyToGet, $iterable)) {
                                yield $keyToGet => $iterable[$keyToGet];

                                return;
                            }

                            /** @var TKey $defaultKey */
                            $defaultKey = 0;

                            yield $defaultKey => $default;

                            return;
                        }

                        foreach ($iterable as $key => $value) {
                            if ($key === $keyToGet) {
                                yield $key => $value;

                                return;
                            }
                        }

                        /** @var TKey $defaultKey */
                        $defaultKey = 0;

                        yield $defaultKey => $default;
                    };
    }
}
