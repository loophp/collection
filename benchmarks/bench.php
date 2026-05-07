<?php

declare(strict_types=1);

$srcDir = $argv[1] ?? __DIR__ . '/../src';
$scenario = $argv[2] ?? 'all';
$iterations = max(1, (int) ($argv[3] ?? 1));
$vendorAutoload = __DIR__ . '/../vendor/autoload.php';

/** @var \Composer\Autoload\ClassLoader $loader */
$loader = require $vendorAutoload;
$loader->setPsr4('loophp\\collection\\', [rtrim($srcDir, '/') . '/']);

use loophp\collection\Collection;

$scenarios = [
    'pipeline' => static function (): void {
        $data = range(1, 50_000);
        Collection::fromIterable($data)
            ->map(static fn (int $v): int => $v * 2)
            ->filter(static fn (int $v): bool => 0 === $v % 4)
            ->map(static fn (int $v): int => $v + 1)
            ->all();
    },
    'reverse' => static function (): void {
        $data = range(1, 5_000);
        Collection::fromIterable($data)->reverse()->all();
    },
    'last_max_min' => static function (): void {
        $data = range(1, 5_000);
        $c = Collection::fromIterable($data);
        $c->last();
        $c->max();
        $c->min();
    },
    'implode' => static function (): void {
        $data = array_map('strval', range(1, 20_000));
        Collection::fromIterable($data)->implode(',');
    },
    'unwindow' => static function (): void {
        $data = range(1, 2_000);
        Collection::fromIterable($data)->window(49)->unwindow()->all();
    },
    'init' => static function (): void {
        $data = range(1, 50_000);
        Collection::fromIterable($data)->init()->all();
    },
    'intersperse' => static function (): void {
        $data = range(1, 50_000);
        Collection::fromIterable($data)->intersperse(0, 3, 1)->all();
    },
    'mapN' => static function (): void {
        $data = range(1, 50_000);
        Collection::fromIterable($data)
            ->mapN(
                static fn (int $v): int => $v + 1,
                static fn (int $v): int => $v * 2,
                static fn (int $v): int => $v - 3
            )
            ->all();
    },
    'every' => static function (): void {
        $data = range(1, 50_000);
        Collection::fromIterable($data)->every(static fn (int $v): bool => $v > 0);
    },
    'scanLeft1' => static function (): void {
        $data = range(1, 30_000);
        Collection::fromIterable($data)
            ->scanLeft1(static fn (int $carry, int $v): int => $carry + $v)
            ->all();
    },
    'tails' => static function (): void {
        $data = range(1, 400);
        Collection::fromIterable($data)->tails()->all();
    },
    'cache' => static function (): void {
        $data = range(1, 15_000);
        $cached = Collection::fromIterable($data)->cache();
        $cached->all();
        $cached->all();
    },
    'fromIterable_all_count' => static function (): void {
        $data = range(1, 100_000);
        $c = Collection::fromIterable($data);
        $c->all();
        $c->count();
    },
];

if ('list' === $scenario) {
    echo implode("\n", array_keys($scenarios)) . "\n";

    exit(0);
}

if ('all' === $scenario) {
    for ($i = 0; $i < $iterations; ++$i) {
        foreach ($scenarios as $fn) {
            $fn();
        }
    }

    exit(0);
}

if (!isset($scenarios[$scenario])) {
    fwrite(STDERR, "Unknown scenario: {$scenario}\n");

    exit(1);
}

for ($i = 0; $i < $iterations; ++$i) {
    $scenarios[$scenario]();
}
