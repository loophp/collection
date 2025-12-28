<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use ArrayAccess;
use Closure;
use Generator;
use loophp\collection\Contract\Collection;
use ReflectionClass;

use function array_key_exists;
use function in_array;
use function is_array;
use function is_object;
use function is_scalar;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Pluck extends AbstractOperation
{
    /**
     * @return Closure(array<int, string>|array-key): (Closure(mixed): (Closure(iterable<TKey, T>): Generator<int, T|iterable<int, T>, mixed, void>))
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @param array<int, string>|array-key $key
             *
             * @return Closure(mixed): (Closure(iterable<TKey, T>): Generator<int, T|iterable<int, T>, mixed, void>)
             */
            static fn (mixed $key): Closure =>
                /**
                 * @return Closure(iterable<TKey, T>): Generator<int, T|iterable<int, T>, mixed, void>
                 */
                static fn (mixed $default): Closure =>
                    /**
                     * @param iterable<TKey, T> $iterable
                     *
                     * @return Generator<int, T|iterable<int, T>, mixed, void>
                     */
                    static function (iterable $iterable) use ($key, $default): Generator {
                        $pick =
                            /**
                             * @param iterable<TKey, T> $iterable
                             * @param iterable<TKey, T>|T $target
                             * @param array<int, string> $key
                             *
                             * @return iterable<int, T>|T
                             */
                            static function (iterable $iterable, mixed $target, array $key, mixed $default = null) use (&$pick) {
                                while (null !== $segment = array_shift($key)) {
                                    if ('*' === $segment) {
                                        if (!is_iterable($target)) {
                                            /** @var T $default */
                                            return $default;
                                        }

                                        /** @var array<int, T> $result */
                                        $result = [];

                                        /** @var iterable<TKey, T>|T $item */
                                        foreach ($target as $item) {
                                            /** @var T $picked */
                                            $picked = $pick($iterable, $item, $key);
                                            $result[] = $picked;
                                        }

                                        $collapse = (new Collapse())()($result);

                                        return in_array('*', $key, true) ? $collapse : $result;
                                    }

                                    if (is_array($target) && array_key_exists($segment, $target)) {
                                        /** @var T $target */
                                        $target = $target[$segment];
                                    } elseif (($target instanceof ArrayAccess) && ($target->offsetExists($segment))) {
                                        /** @var T $target */
                                        $target = $target[$segment];
                                    } elseif ($target instanceof Collection) {
                                        /** @var T $target */
                                        $target = $target->get($segment, $default);
                                    } elseif (is_object($target) && property_exists($target, $segment)) {
                                        /** @var T $target */
                                        $target = (new ReflectionClass($target))->getProperty($segment)->getValue($target);
                                    } else {
                                        /** @var T $target */
                                        $target = $default;
                                    }
                                }

                                return $target;
                            };

                        $segments = is_scalar($key) ? explode('.', trim((string) $key, '.')) : $key;

                        foreach ($iterable as $value) {
                            yield $pick($iterable, $value, $segments, $default);
                        }
                    };
    }
}
