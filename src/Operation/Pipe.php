<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Pipe extends AbstractOperation
{
    /**
     * @return Closure(callable ...): Closure
     */
    public function __invoke(): Closure
    {
        return
            /**
             * @return Closure(iterable<mixed, mixed>): iterable<mixed, mixed>
             */
            static function (callable ...$operations): Closure {
                $pipeline =
                    /**
                     * @param iterable<mixed, mixed> $iterable
                     *
                     * @return iterable<mixed, mixed>
                     */
                    static fn (iterable $iterable): iterable => $iterable;

                foreach ($operations as $operation) {
                    $previous = $pipeline;
                    $pipeline =
                        /**
                         * @param iterable<mixed, mixed> $iterable
                         *
                         * @return iterable<mixed, mixed>
                         */
                        static function (iterable $iterable) use ($previous, $operation): iterable {
                            /** @var iterable<mixed, mixed> $result */
                            $result = $operation($previous($iterable));

                            return $result;
                        };
                }

                return $pipeline;
            };
    }
}
