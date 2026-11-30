<?php

declare(strict_types=1);

namespace tests\loophp\collection\Utils;

use loophp\collection\Utils\StrictSet;
use PHPUnit\Framework\TestCase;
use stdClass;

use const INF;
use const NAN;

/**
 * @internal
 *
 * @coversDefaultClass \loophp\collection\Utils\StrictSet
 */
final class StrictSetTest extends TestCase
{
    public function testAddAndHasAllTypes(): void
    {
        $set = new StrictSet();

        // ints vs numeric strings
        self::assertFalse($set->has(1));
        self::assertTrue($set->add(1));
        self::assertFalse($set->add(1));
        self::assertTrue($set->has(1));
        self::assertFalse($set->has('1'));
        self::assertTrue($set->add('1'));
        self::assertFalse($set->add('1'));
        self::assertTrue($set->has('1'));
        self::assertFalse($set->has('01'));
        self::assertTrue($set->add('01'));
        self::assertTrue($set->has('01'));

        // strings
        self::assertFalse($set->has('foo'));
        self::assertTrue($set->add('foo'));
        self::assertFalse($set->add('foo'));
        self::assertTrue($set->has('foo'));

        // null
        self::assertFalse($set->has(null));
        self::assertTrue($set->add(null));
        self::assertFalse($set->add(null));
        self::assertTrue($set->has(null));

        // bools (strict vs 0/1)
        self::assertFalse($set->has(true));
        self::assertFalse($set->has(false));
        self::assertTrue($set->add(true));
        self::assertFalse($set->add(true));
        self::assertTrue($set->has(true));
        self::assertFalse($set->has(false));
        self::assertTrue($set->add(false));
        self::assertFalse($set->add(false));
        self::assertTrue($set->has(false));
        self::assertFalse($set->has(0));

        // floats (+0.0 === -0.0, INF, NAN !== NAN)
        self::assertFalse($set->has(1.5));
        self::assertTrue($set->add(1.5));
        self::assertFalse($set->add(1.5));
        self::assertTrue($set->has(1.5));
        self::assertFalse($set->has(0.0));
        self::assertTrue($set->add(0.0));
        self::assertFalse($set->add(-0.0));
        self::assertTrue($set->has(-0.0));
        self::assertTrue($set->add(INF));
        self::assertTrue($set->has(INF));
        self::assertFalse($set->has(-INF));
        self::assertTrue($set->add(NAN));
        self::assertTrue($set->add(NAN));
        self::assertFalse($set->has(NAN));

        // objects (identity)
        $obj1 = new stdClass();
        $obj2 = new stdClass();
        self::assertFalse($set->has($obj1));
        self::assertTrue($set->add($obj1));
        self::assertFalse($set->add($obj1));
        self::assertTrue($set->has($obj1));
        self::assertFalse($set->has($obj2));

        // arrays
        self::assertFalse($set->has([1, 2]));
        self::assertTrue($set->add([1, 2]));
        self::assertFalse($set->add([1, 2]));
        self::assertTrue($set->has([1, 2]));
        self::assertFalse($set->has([1, '2']));
    }

    public function testFromIterable(): void
    {
        $set = StrictSet::fromIterable([1, 'a', null, true, 2.5, [1]]);

        self::assertTrue($set->has(1));
        self::assertFalse($set->has('1'));
        self::assertTrue($set->has('a'));
        self::assertTrue($set->has(null));
        self::assertTrue($set->has(true));
        self::assertFalse($set->has(false));
        self::assertTrue($set->has(2.5));
        self::assertTrue($set->has([1]));
        self::assertFalse($set->has([2]));
    }
}
