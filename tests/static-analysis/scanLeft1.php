<?php

declare(strict_types=1);

include __DIR__ . '/../../vendor/autoload.php';

use loophp\collection\Collection;
use loophp\collection\Contract\Collection as CollectionInterface;

$concat = static fn (string $carry, string $string): string => sprintf('%s%s', $carry, $string);
$toString = static fn (int|string $carry, int $value): string => sprintf('Item %s', $value);

/**
 * @param CollectionInterface<int, string> $collection
 */
function scanLeft1_checkListString(CollectionInterface $collection): void {}

/**
 * @phpstan-param CollectionInterface<int, int<0, max>|non-falsy-string> $collection
 *
 * @psalm-param CollectionInterface<int, int|non-empty-string> $collection
 */
function scanLeft1_checkListOfSize1String(CollectionInterface $collection): void {}

/**
 * @phpstan-param CollectionInterface<string|int, int<0, 255>|string> $collection
 *
 * @psalm-param CollectionInterface<string|int, string|int> $collection
 */
function scanLeft1_checkMixedInput(CollectionInterface $collection): void {}

$intGenerator
    /**
     * @return Generator<int, int>
     */
    = static function (): Generator {
        while (true) {
            $int = random_int(0, mt_getrandmax());

            yield $int => $int;
        }
    };

// see Psalm bug: https://github.com/vimeo/psalm/issues/6108
scanLeft1_checkListString(Collection::fromIterable(range('a', 'c'))->scanLeft1($concat));
scanLeft1_checkListOfSize1String(Collection::fromIterable($intGenerator())->scanLeft1($toString));
scanLeft1_checkMixedInput(Collection::fromIterable(array_combine(range('a', 'e'), range('a', 'e')))->scanLeft1(static fn (int|string $carry, string $value): int => ord($value)));
