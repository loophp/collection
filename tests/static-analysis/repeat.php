<?php

declare(strict_types=1);

include __DIR__ . '/../../vendor/autoload.php';

use loophp\collection\Collection;
use loophp\collection\Contract\Collection as CollectionInterface;
use tests\loophp\collection\NamedItem;

/**
 * @param CollectionInterface<int, string> $collection
 */
function repeat_checkStringList(CollectionInterface $collection): void {}

/**
 * @param CollectionInterface<int, int> $collection
 */
function repeat_checkIntList(CollectionInterface $collection): void {}

/**
 * @param CollectionInterface<int, NamedItem> $collection
 */
function repeat_checkObjectList(CollectionInterface $collection): void {}

/**
 * @param CollectionInterface<int, null> $collection
 */
function repeat_checkNullList(CollectionInterface $collection): void {}

repeat_checkStringList(Collection::repeat('a'));
repeat_checkStringList(Collection::repeat('a', 3));
repeat_checkIntList(Collection::repeat(42, 5));
repeat_checkObjectList(Collection::repeat(new NamedItem('izumi'), 2));
repeat_checkNullList(Collection::repeat(null, 3));

// VALID failures

/** @psalm-suppress InvalidArgument @phpstan-ignore-next-line */
repeat_checkIntList(Collection::repeat('a', 3));
/** @psalm-suppress InvalidArgument @phpstan-ignore-next-line */
repeat_checkStringList(Collection::repeat(42));
