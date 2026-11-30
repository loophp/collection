<?php

declare(strict_types=1);

$srcDir = $argv[1] ?? __DIR__ . '/../src';
$scenario = $argv[2] ?? 'all';
$iterations = max(1, (int) ($argv[3] ?? 1));
$vendorAutoload = __DIR__ . '/../vendor/autoload.php';

/** @var Composer\Autoload\ClassLoader $loader */
$loader = require $vendorAutoload;
$loader->setPsr4('loophp\collection\\', [rtrim($srcDir, '/') . '/']);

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
        Collection::fromIterable($data)->every(static fn (int $v): bool => 0 < $v);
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
    'distinct_duplicate' => static function (): void {
        $data = array_merge(range(1, 500), range(250, 750));
        Collection::fromIterable($data)->distinct()->all();
        Collection::fromIterable($data)->duplicate()->all();
    },
    'diff_intersect' => static function (): void {
        $data = range(1, 3_000);
        $other = range(1_500, 2_000);
        Collection::fromIterable($data)->diff(...$other)->all();
        Collection::fromIterable($data)->intersect(...$other)->all();
    },
    'frequency' => static function (): void {
        $data = array_map(static fn (int $i): int => $i % 400, range(1, 3_000));
        Collection::fromIterable($data)->frequency()->all(false);
    },
    'entropy' => static function (): void {
        $data = array_map(static fn (int $i): int => $i % 20, range(1, 120));
        Collection::fromIterable($data)->entropy()->all();
    },
    'column' => static function (): void {
        $rows = [];

        for ($i = 0; 1_000 > $i; ++$i) {
            $rows[] = ['id' => $i, 'a' => $i * 2, 'b' => $i * 3, 'c' => $i * 4, 'd' => $i * 5];
        }
        Collection::fromIterable($rows)->column('c')->all();
    },
    'get' => static function (): void {
        $data = range(1, 10_000);
        $c = Collection::fromIterable($data);

        for ($i = 0; 20 > $i; ++$i) {
            $c->get(9_999);
        }
    },
    'foldLeft1_foldRight' => static function (): void {
        $data = range(1, 10_000);
        $c = Collection::fromIterable($data);
        $c->foldLeft1(static fn (int $carry, int $v): int => $carry + $v);
        $c->foldRight(static fn (int $carry, int $v): int => $carry + $v, 0);
    },
    'equals' => static function (): void {
        $a = range(1, 1_000);
        $b = array_reverse($a);
        Collection::fromIterable($a)->equals($b);
    },
    'pluck' => static function (): void {
        $items = [];

        for ($i = 0; 5_000 > $i; ++$i) {
            $items[] = new class($i) {
                /**
                 * @var array{bar: int}
                 */
                public array $foo;

                public function __construct(int $i)
                {
                    $this->foo = ['bar' => $i];
                }
            };
        }
        Collection::fromIterable($items)->pluck('foo.bar')->all();
    },
    'window' => static function (): void {
        $data = range(1, 10_000);
        Collection::fromIterable($data)->window(10)->all();
    },
    'groupBy' => static function (): void {
        $data = range(1, 20_000);
        Collection::fromIterable($data)->groupBy(static fn (int $v): int => $v % 50)->all(false);
    },
    'inits' => static function (): void {
        $data = range(1, 400);
        Collection::fromIterable($data)->inits()->all();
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
    fwrite(\STDERR, "Unknown scenario: {$scenario}\n");

    exit(1);
}

for ($i = 0; $i < $iterations; ++$i) {
    $scenarios[$scenario]();
}
