<?php

declare(strict_types=1);

namespace App;

use loophp\collection\Collection;

include __DIR__ . '/../../../../vendor/autoload.php';

// Example 1 -> Repeat a value a fixed number of times
$collection = Collection::repeat('a', 3); // [0 => 'a', 1 => 'a', 2 => 'a']

// Example 2 -> Repeat a value indefinitely (lazy) and take the first 5 items
$collection = Collection::repeat(0)
    ->limit(5); // [0 => 0, 1 => 0, 2 => 0, 3 => 0, 4 => 0]

// Example 3 -> Repeat zero times produces an empty collection
$collection = Collection::repeat('a', 0); // []

// Example 4 -> Combine with zip or interleave
$collection = Collection::fromIterable(['a', 'b', 'c'])
    ->zip(Collection::repeat(true, 3)); // [['a', true], ['b', true], ['c', true]]
