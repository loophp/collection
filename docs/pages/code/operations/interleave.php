<?php

declare(strict_types=1);

namespace App;

use loophp\collection\Collection;

use const INF;

include __DIR__ . '/../../../../vendor/autoload.php';

// Example 1 -> Interleaving two iterables of equal length
$collection = Collection::fromIterable([1, 2, 3])
    ->interleave(['a', 'b', 'c']); // [1, 'a', 2, 'b', 3, 'c'] (normalized)

// Example 2 -> Interleaving multiple iterables of unequal length
$collection = Collection::fromIterable([1, 2, 3, 4])
    ->interleave(['a', 'b'], ['X']); // [1, 'a', 'X', 2, 'b', 3, 4] (normalized)

// Example 3 -> Keys from each iterable are preserved
$collection = Collection::fromIterable(['a' => 1, 'b' => 2])
    ->interleave(['c' => 'x', 'd' => 'y'])
    ->all(false); // ['a' => 1, 'c' => 'x', 'b' => 2, 'd' => 'y']

// Example 4 -> Interleaving infinite collections lazily
$evens = Collection::range(0, INF, 2);
$odds = Collection::range(1, INF, 2);

$collection = $evens
    ->interleave($odds)
    ->limit(6); // [0.0, 1.0, 2.0, 3.0, 4.0, 5.0]
