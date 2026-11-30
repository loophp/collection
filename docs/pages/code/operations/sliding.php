<?php

declare(strict_types=1);

namespace App;

use loophp\collection\Collection;

use const INF;

include __DIR__ . '/../../../../vendor/autoload.php';

// Example 1 -> Sliding windows of size 3 with default step = 1
$collection = Collection::fromIterable(range(1, 5))
    ->sliding(3); // [[1, 2, 3], [2, 3, 4], [3, 4, 5]]

// Example 2 -> Overlapping windows with step < size
$collection = Collection::fromIterable(range(1, 5))
    ->sliding(3, 2); // [[1, 2, 3], [3, 4, 5]]

// Example 3 -> Non-overlapping complete windows (step === size)
$collection = Collection::fromIterable(range(1, 5))
    ->sliding(2, 2); // [[1, 2], [3, 4]]

// Example 4 -> Skipping elements between windows (step > size)
$collection = Collection::fromIterable(range(1, 6))
    ->sliding(2, 3); // [[1, 2], [4, 5]]

// Example 5 -> Works lazily on infinite collections
$collection = Collection::range(1, INF)
    ->sliding(3, 2)
    ->limit(3); // [[1.0, 2.0, 3.0], [3.0, 4.0, 5.0], [5.0, 6.0, 7.0]]
