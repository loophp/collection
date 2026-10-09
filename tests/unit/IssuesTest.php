<?php

declare(strict_types=1);

namespace tests\loophp\collection;

use loophp\collection\Collection;
use loophp\PhpUnitIterableAssertions\Traits\IterableAssertions;
use PHPUnit\Framework\TestCase;
use tests\loophp\collection\Traits\GenericCollectionProviders;

use const INF;

/**
 * @internal
 *
 * @coversDefaultClass \loophp\collection
 */
final class IssuesTest extends TestCase
{
    use GenericCollectionProviders;
    use IterableAssertions;

    public function testCollectionSorting(): void
    {
        $input = Collection::fromIterable([
            self::createValueObject(id: 1, weight: 2),
            self::createValueObject(id: 160, weight: 1),
            self::createValueObject(id: 1600, weight: 3),
            self::createValueObject(id: 2, weight: 2),
            self::createValueObject(id: 150, weight: 1),
            self::createValueObject(id: 1500, weight: 3),
            self::createValueObject(id: 3, weight: 2),
        ])
            ->sort(callback: static fn (object $a, object $b): int => $a->weight <=> $b->weight)
            ->map(static fn (object $item): int => $item->id);

        self::assertEquals([160, 150, 1, 2, 3, 1600, 1500], $input->all());
    }

    public function testDecoratorCountIn(): void
    {
        $counter = 0;

        $result = CustomCollection::fromIterable(['a', 'b', 'c'])
            ->countIn($counter)
            ->all();

        self::assertSame(['a', 'b', 'c'], $result);
        self::assertSame(3, $counter);
    }

    public function testDecoratorScaleForwardsBase(): void
    {
        $expected = Collection::fromIterable([0, 2, 4, 6, 8, 10])
            ->scale(0, 10, 5, 15, 3)
            ->all();

        $actual = CustomCollection::fromIterable([0, 2, 4, 6, 8, 10])
            ->scale(0, 10, 5, 15, 3)
            ->all();

        self::assertSame($expected, $actual);
    }

    public function testDistinctAndDuplicateCanBeIteratedMultipleTimes(): void
    {
        $distinct = Collection::fromIterable([1, 2, 2, 3])->distinct();
        self::assertSame([0 => 1, 1 => 2, 3 => 3], $distinct->all(false));
        self::assertSame([0 => 1, 1 => 2, 3 => 3], $distinct->all(false));

        $distinctCustom = Collection::fromIterable([1, 2, 2, 3])->distinct(
            static fn (int $left) => static fn (int $right): bool => $left === $right
        );
        self::assertSame([0 => 1, 1 => 2, 3 => 3], $distinctCustom->all(false));
        self::assertSame([0 => 1, 1 => 2, 3 => 3], $distinctCustom->all(false));

        $duplicate = Collection::fromIterable([1, 2, 2, 3])->duplicate();
        self::assertSame([2 => 2], $duplicate->all(false));
        self::assertSame([2 => 2], $duplicate->all(false));

        $duplicateCustom = Collection::fromIterable([1, 2, 2, 3])->duplicate(
            static fn (int $left) => static fn (int $right): bool => $left === $right
        );
        self::assertSame([2 => 2], $duplicateCustom->all(false));
        self::assertSame([2 => 2], $duplicateCustom->all(false));

        $dedupe = Collection::fromIterable([1, 1, 2, 2, 1])->dedupe();
        self::assertSame([0 => 1, 2 => 2, 4 => 1], $dedupe->all(false));
        self::assertSame([0 => 1, 2 => 2, 4 => 1], $dedupe->all(false));

        $infinite = Collection::fromIterable([1, 1, 2, 2])->cycle()->dedupe()->limit(6);
        self::assertSame([1, 2, 1, 2, 1, 2], $infinite->all());

        $interleaved = Collection::fromIterable(['a' => 1, 'b' => 2])->interleave(['c' => 3, 'd' => 4]);
        self::assertSame(['a' => 1, 'c' => 3, 'b' => 2, 'd' => 4], $interleaved->all(false));
        self::assertSame(['a' => 1, 'c' => 3, 'b' => 2, 'd' => 4], $interleaved->all(false));

        $infiniteInterleave = Collection::range(0, INF, 2)
            ->interleave(Collection::range(1, INF, 2))
            ->limit(6);
        self::assertSame([0.0, 1.0, 2.0, 3.0, 4.0, 5.0], $infiniteInterleave->all());

        $sliding = Collection::fromIterable([1, 2, 3, 4])->sliding(2);
        self::assertSame([[1, 2], [2, 3], [3, 4]], $sliding->all());
        self::assertSame([[1, 2], [2, 3], [3, 4]], $sliding->all());

        $infiniteSliding = Collection::range(1, INF)
            ->sliding(3, 2)
            ->limit(3);
        self::assertSame([[1.0, 2.0, 3.0], [3.0, 4.0, 5.0], [5.0, 6.0, 7.0]], $infiniteSliding->all());
    }

    public function testIssue264()
    {
        $subject = Collection::fromCallable(static function () {
            yield 100 => 'a';

            yield 200 => 'b';

            yield 300 => 'c';

            yield 400 => 'd';
        })->cache();

        self::assertEquals('a', $subject->get(100));
        self::assertEquals('b', $subject->get(200));
        self::assertEquals('c', $subject->get(300));
        self::assertEquals('d', $subject->get(400));
    }

    public function testIssue331(): void
    {
        $valueObjectFactory = static fn (int $id, int $weight) => new class($id, $weight) {
            public function __construct(
                public readonly int $id,
                public readonly int $weight,
            ) {}
        };

        $input = Collection::fromIterable([
            $valueObjectFactory(id: 1, weight: 1),
            $valueObjectFactory(id: 2, weight: 1),
            $valueObjectFactory(id: 3, weight: 1),
        ])
            ->sort(callback: static fn (object $a, object $b): int => $a->weight <=> $b->weight)
            ->map(static fn ($item): int => $item->id);

        self::assertEquals([1, 2, 3], $input->all());
    }

    public function testPhpSorting(): void
    {
        $input = [
            self::createValueObject(id: 1, weight: 2),
            self::createValueObject(id: 160, weight: 1),
            self::createValueObject(id: 1600, weight: 3),
            self::createValueObject(id: 2, weight: 2),
            self::createValueObject(id: 150, weight: 1),
            self::createValueObject(id: 1500, weight: 3),
            self::createValueObject(id: 3, weight: 2),
        ];

        usort($input, static fn (object $a, object $b): int => $a->weight <=> $b->weight);

        $collection = Collection::fromIterable($input)->map(static fn (object $item): int => $item->id);

        self::assertEquals([160, 150, 1, 2, 3, 1600, 1500], $collection->all());
    }

    public function testScaleFiltersOutOfBoundsValues(): void
    {
        $result = Collection::fromIterable([-5, 0, 5, 10, 15])
            ->scale(0, 10)
            ->all(false);

        self::assertSame([1 => 0.0, 2 => 0.5, 3 => 1.0], $result);
    }

    private static function createValueObject(int $id, int $weight): object
    {
        return new class($id, $weight) {
            public function __construct(
                public int $id,
                public int $weight,
            ) {}
        };
    }
}
