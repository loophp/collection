<?php

declare(strict_types=1);

namespace App;

use loophp\collection\Collection;

include __DIR__ . '/../../../../vendor/autoload.php';

$log = [];

$collection = Collection::fromIterable(range(1, 5))
    ->tap(
        static function (int $value) use (&$log): void {
            $log[] = $value;
        }
    )
    ->map(static fn (int $value): int => $value * 2);

$result = $collection->all(); // [2, 4, 6, 8, 10]
// $log is [1, 2, 3, 4, 5]
