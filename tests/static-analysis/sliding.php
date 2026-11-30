<?php

declare(strict_types=1);

include __DIR__ . '/../../vendor/autoload.php';

use loophp\collection\Collection;
use loophp\collection\Contract\Collection as CollectionInterface;

/**
 * @param CollectionInterface<int, non-empty-list<int>> $collection
 */
function sliding_checkListInt(CollectionInterface $collection): void {}

/**
 * @param CollectionInterface<int, non-empty-list<string>> $collection
 */
function sliding_checkListString(CollectionInterface $collection): void {}

sliding_checkListInt(Collection::fromIterable([1, 2, 3, 4])->sliding(2));
sliding_checkListInt(Collection::fromIterable([1, 2, 3, 4, 5])->sliding(3, 2));
sliding_checkListString(Collection::fromIterable(range('a', 'e'))->sliding(2));
sliding_checkListString(Collection::fromIterable(['a' => 'A', 'b' => 'B', 'c' => 'C'])->sliding(2, 1));

// VALID failures

/** @psalm-suppress InvalidArgument @phpstan-ignore-next-line */
sliding_checkListInt(Collection::fromIterable(range('a', 'e'))->sliding(2));
/** @psalm-suppress InvalidArgument @phpstan-ignore-next-line */
sliding_checkListString(Collection::fromIterable([1, 2, 3])->sliding(2));
