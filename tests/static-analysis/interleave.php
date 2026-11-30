<?php

declare(strict_types=1);

include __DIR__ . '/../../vendor/autoload.php';

use loophp\collection\Collection;
use loophp\collection\Contract\Collection as CollectionInterface;

/**
 * @phpstan-param CollectionInterface<int, int> $collection
 *
 * @psalm-param CollectionInterface<int<0, max>, int> $collection
 */
function interleave_checkIntList(CollectionInterface $collection): void {}

/**
 * @phpstan-param CollectionInterface<int, int|string> $collection
 *
 * @psalm-param CollectionInterface<int<0, max>, int|string> $collection
 */
function interleave_checkIntStringList(CollectionInterface $collection): void {}

/**
 * @param CollectionInterface<int|string, int|string> $collection
 */
function interleave_checkMixedMap(CollectionInterface $collection): void {}

interleave_checkIntList(Collection::fromIterable(range(1, 3))->interleave(range(4, 6)));
interleave_checkIntStringList(Collection::fromIterable(range(1, 3))->interleave(range('a', 'c')));
interleave_checkMixedMap(Collection::fromIterable(['a' => 1, 'b' => 2])->interleave(['x', 'y']));

// VALID failures

/** @psalm-suppress InvalidArgument @phpstan-ignore-next-line */
interleave_checkIntList(Collection::fromIterable(range(1, 3))->interleave(range('a', 'c')));
