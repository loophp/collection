<?php

declare(strict_types=1);

namespace tests\loophp\collection\Utils;

use loophp\collection\Utils\StrictFrequencyMap;
use PHPUnit\Framework\TestCase;
use stdClass;

use const NAN;

/**
 * @internal
 *
 * @coversDefaultClass \loophp\collection\Utils\StrictFrequencyMap
 */
final class StrictFrequencyMapTest extends TestCase
{
    public function testIncrementAndEntriesAllTypes(): void
    {
        $map = new StrictFrequencyMap();
        $obj1 = new stdClass();
        $obj2 = new stdClass();

        self::assertSame(1, $map->increment(1));
        self::assertSame(2, $map->increment(1));
        self::assertSame(1, $map->increment('1'));
        self::assertSame(2, $map->increment('1'));
        self::assertSame(1, $map->increment($obj1));
        self::assertSame(2, $map->increment($obj1));
        self::assertSame(1, $map->increment($obj2));
        self::assertSame(1, $map->increment(null));
        self::assertSame(2, $map->increment(null));
        self::assertSame(1, $map->increment(true));
        self::assertSame(2, $map->increment(true));
        self::assertSame(1, $map->increment(false));
        self::assertSame(2, $map->increment(false));
        self::assertSame(1, $map->increment(0.0));
        self::assertSame(2, $map->increment(-0.0));
        self::assertSame(1, $map->increment(NAN));
        self::assertSame(1, $map->increment(NAN));
        self::assertSame(1, $map->increment([1, 2]));
        self::assertSame(2, $map->increment([1, 2]));

        $entries = $map->entries();

        self::assertCount(11, $entries);
        self::assertSame([2, 1], $entries[0]);
        self::assertSame([2, '1'], $entries[1]);
        self::assertSame([2, $obj1], $entries[2]);
        self::assertSame([1, $obj2], $entries[3]);
        self::assertSame([2, null], $entries[4]);
        self::assertSame([2, true], $entries[5]);
        self::assertSame([2, false], $entries[6]);
        self::assertSame([2, 0.0], $entries[7]);
        self::assertSame(1, $entries[8][0]);
        self::assertNan($entries[8][1]);
        self::assertSame(1, $entries[9][0]);
        self::assertNan($entries[9][1]);
        self::assertSame([2, [1, 2]], $entries[10]);
    }
}
