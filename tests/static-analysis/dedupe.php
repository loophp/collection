<?php

declare(strict_types=1);

include __DIR__ . '/../../vendor/autoload.php';

use loophp\collection\Collection;
use loophp\collection\Contract\Collection as CollectionInterface;
use tests\loophp\collection\NamedItem;

/**
 * @phpstan-param CollectionInterface<int, int> $collection
 *
 * @psalm-param CollectionInterface<int<0, 3>, 11|12|13> $collection
 */
function dedupe_checkIntList(CollectionInterface $collection): void {}
/**
 * @param CollectionInterface<int, NamedItem> $collection
 */
function dedupe_checkObjectList(CollectionInterface $collection): void {}
/**
 * @param CollectionInterface<string, string> $collection
 */
function dedupe_checkMap(CollectionInterface $collection): void {}

$catGenerator
    /**
     * @return Generator<int, NamedItem>
     */
    = static function (): Generator {
        $names = ['izumi', 'nakano', 'booba'];

        while (true) {
            yield new NamedItem($names[array_rand($names)]);
        }
    };

$accessor = static fn (NamedItem $object): string => $object->name();
$stringComparator = static fn (string $left): Closure => static fn (string $right): bool => $left === $right;
$objectComparator = static fn (NamedItem $left): Closure => static fn (NamedItem $right): bool => $left->name() === $right->name();

dedupe_checkIntList(Collection::fromIterable([11, 11, 12, 13])->dedupe());
dedupe_checkMap(Collection::fromIterable(['foo' => 'f', 'bar' => 'f', 'baz' => 'b'])->dedupe());

dedupe_checkObjectList(Collection::fromIterable($catGenerator())->dedupe());
dedupe_checkObjectList(Collection::fromIterable($catGenerator())->dedupe($objectComparator));
dedupe_checkObjectList(Collection::fromIterable($catGenerator())->dedupe($stringComparator, $accessor));
dedupe_checkObjectList(Collection::fromIterable($catGenerator())->dedupe(null, $accessor));

// VALID failures

// `dedupe` does not change the collection types TKey, T
/** @psalm-suppress InvalidArgument @phpstan-ignore-next-line */
dedupe_checkIntList(Collection::fromIterable(['a', 'b', 'c'])->dedupe());
/** @psalm-suppress InvalidArgument @phpstan-ignore-next-line */
dedupe_checkMap(Collection::fromIterable(['foo' => 1, 'bar' => 2, 'baz' => 'f'])->dedupe());

// mixing object comparator parameter types
$objectComparator = static fn (NamedItem $left): Closure => static fn (string $right): bool => $left->name() === $right;
/** @psalm-suppress InvalidArgument @phpstan-ignore-next-line */
dedupe_checkObjectList(Collection::fromIterable($catGenerator())->dedupe($objectComparator));

// using wrong type parameter for accessor callback
$accessor = static fn (string $object): string => $object;
/** @psalm-suppress InvalidArgument @phpstan-ignore-next-line */
dedupe_checkObjectList(Collection::fromIterable($catGenerator())->dedupe(null, $accessor));

// comparator parameter types need to match accessor return type
/** @psalm-suppress InvalidArgument @phpstan-ignore-next-line */
dedupe_checkObjectList(Collection::fromIterable($catGenerator())->dedupe($objectComparator, $accessor));
