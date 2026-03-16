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
            static fn (callable ...$operations): Closure =>
                /**
                 * @param iterable<mixed, mixed> $iterable
                 *
                 * @return iterable<mixed, mixed>
                 */
                static function (iterable $iterable) use ($operations): iterable {
                    foreach ($operations as $operation) {
                        /** @var iterable<mixed, mixed> $iterable */
                        $iterable = $operation($iterable);
                    }

                    return $iterable;
                };
    }
}
