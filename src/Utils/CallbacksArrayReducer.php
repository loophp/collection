<?php

declare(strict_types=1);

namespace loophp\collection\Utils;

use Closure;

use function count;

/**
 * @internal
 *
 * @immutable
 */
final class CallbacksArrayReducer
{
    /**
     * @return Closure(array<array-key, callable>): (Closure(mixed ...): bool)
     */
    public static function or(): Closure
    {
        return
            /**
             * @param array<array-key, callable> $callbacks
             *
             * @return Closure(mixed ...): bool
             */
            static function (array $callbacks): Closure {
                if (1 === count($callbacks)) {
                    $callback = reset($callbacks);

                    return static fn (mixed ...$parameters): bool => (bool) $callback(...$parameters);
                }

                return static function (mixed ...$parameters) use ($callbacks): bool {
                    foreach ($callbacks as $callback) {
                        if ((bool) $callback(...$parameters)) {
                            return true;
                        }
                    }

                    return false;
                };
            };
    }
}
