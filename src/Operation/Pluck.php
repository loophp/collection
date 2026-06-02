<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use ArrayAccess;
use Closure;
use Generator;
use loophp\collection\Contract\Collection;
use ReflectionProperty;

use function array_key_exists;
use function array_values;
use function count;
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
            static function (mixed $key): Closure {
                /** @var list<array-key> $segments */
                $segments = is_scalar($key) ? explode('.', trim((string) $key, '.')) : array_values($key);
                $segmentCount = count($segments);
                /** @var array<int, bool> $hasWildcardAfter */
                $hasWildcardAfter = [];
                $seenWildcard = false;

                for ($i = $segmentCount - 1; 0 <= $i; --$i) {
                    $hasWildcardAfter[$i] = $seenWildcard;

                    if ('*' === $segments[$i]) {
                        $seenWildcard = true;
                    }
                }

                return
                    /**
                     * @return Closure(iterable<TKey, T>): Generator<int, T|iterable<int, T>, mixed, void>
                     */
                    static fn (mixed $default): Closure =>
                        /**
                         * @param iterable<TKey, T> $iterable
                         *
                         * @return Generator<int, T|iterable<int, T>, mixed, void>
                         */
                        static function (iterable $iterable) use ($segments, $segmentCount, $hasWildcardAfter, $default): Generator {
                            /** @var array<string, ReflectionProperty> $propertyCache */
                            $propertyCache = [];

                            $pick =
                                /**
                                 * @param iterable<TKey, T>|T $target
                                 *
                                 * @return iterable<int, T>|T
                                 */
                                static function (mixed $target, int $offset, mixed $default = null) use (&$pick, &$propertyCache, $segments, $segmentCount, $hasWildcardAfter) {
                                    for ($i = $offset; $i < $segmentCount; ++$i) {
                                        $segment = $segments[$i];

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
                                                $picked = $pick($item, $i + 1);
                                                $result[] = $picked;
                                            }

                                            if ($hasWildcardAfter[$i]) {
                                                return (new Collapse())()($result);
                                            }

                                            return $result;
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
                                        } elseif (is_object($target) && property_exists($target, (string) $segment)) {
                                            $propName = (string) $segment;
                                            $cacheKey = $target::class . "\0" . $propName;
                                            $property = $propertyCache[$cacheKey] ??= new ReflectionProperty($target, $propName);
                                            /** @var T $target */
                                            $target = $property->getValue($target);
                                        } else {
                                            /** @var T $target */
                                            $target = $default;
                                        }
                                    }

                                    return $target;
                                };

                            foreach ($iterable as $value) {
                                yield $pick($value, 0, $default);
                            }
                        };
            };
    }
}
