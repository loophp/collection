<?php

declare(strict_types=1);

namespace loophp\collection\Operation;

use Closure;
use Generator;

use function array_slice;
use function count;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 */
final class Combinate extends AbstractOperation
{
    /**
     * @return Closure(?int): (Closure(iterable<TKey, T>): Generator<int, array<int, T>>)
     */
    public function __invoke(): Closure
    {
        return static fn (?int $length = null): Closure =>
            /**
             * @param iterable<TKey, T> $iterable
             *
             * @return Generator<int, array<int, T>>
             */
            static function (iterable $iterable) use ($length): Generator {
                /** @var list<T> $dataset */
                $dataset = [];

                foreach ($iterable as $value) {
                    $dataset[] = $value;
                }

                if (null !== $length && 0 < $length) {
                    yield from self::getCombinations($dataset, $length);

                    return;
                }

                $collectionSize = count($dataset);

                if (0 === $length) {
                    yield from self::getCombinations($dataset, $collectionSize);

                    return;
                }

                for ($i = 1; $i <= $collectionSize; ++$i) {
                    yield from self::getCombinations($dataset, $i);
                }
            };
    }

    /**
     * @template U
     *
     * @param array<int, U> $dataset
     *
     * @return Generator<int, array<int, U>>
     */
    private static function getCombinations(array $dataset, int $length): Generator
    {
        for ($i = 0; count($dataset) - $length >= $i; ++$i) {
            if (1 === $length) {
                yield [$dataset[$i]];

                continue;
            }

            foreach (self::getCombinations(array_slice($dataset, $i + 1), $length - 1) as $permutation) {
                array_unshift($permutation, $dataset[$i]);

                yield $permutation;
            }
        }
    }
}
