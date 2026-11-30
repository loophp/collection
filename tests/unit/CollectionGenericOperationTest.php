<?php

declare(strict_types=1);

namespace tests\loophp\collection;

use loophp\collection\Collection;
use loophp\PhpUnitIterableAssertions\Traits\IterableAssertions;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use tests\loophp\collection\Traits\GenericCollectionProviders;

/**
 * @internal
 *
 * @coversNothing
 */
final class CollectionGenericOperationTest extends TestCase
{
    use GenericCollectionProviders;
    use IterableAssertions;

    #[DataProvider('allOperationProvider')]
    #[DataProvider('appendOperationProvider')]
    #[DataProvider('applyOperationProvider')]
    #[DataProvider('associateOperationProvider')]
    #[DataProvider('averagesOperationProvider')]
    #[DataProvider('cacheOperationProvider')]
    #[DataProvider('chunkOperationProvider')]
    #[DataProvider('coalesceOperationProvider')]
    #[DataProvider('collapseOperationProvider')]
    #[DataProvider('columnOperationProvider')]
    #[DataProvider('combinateOperationProvider')]
    #[DataProvider('combineOperationProvider')]
    #[DataProvider('compactOperationProvider')]
    #[DataProvider('cycleOperationProvider')]
    #[DataProvider('dedupeOperationProvider')]
    #[DataProvider('diffOperationProvider')]
    #[DataProvider('diffKeysOperationProvider')]
    #[DataProvider('dispersionOperationProvider')]
    #[DataProvider('distinctOperationProvider')]
    #[DataProvider('dropOperationProvider')]
    #[DataProvider('dropWhileOperationProvider')]
    #[DataProvider('dumpOperationProvider')]
    #[DataProvider('duplicateOperationProvider')]
    #[DataProvider('entropyOperationProvider')]
    #[DataProvider('explodeOperationProvider')]
    #[DataProvider('filterOperationProvider')]
    #[DataProvider('flatMapOperationProvider')]
    #[DataProvider('flattenOperationProvider')]
    #[DataProvider('flipOperationProvider')]
    #[DataProvider('forgetOperationProvider')]
    #[DataProvider('frequencyOperationProvider')]
    #[DataProvider('groupOperationProvider')]
    #[DataProvider('groupByOperationProvider')]
    #[DataProvider('ifThenElseOperationProvider')]
    #[DataProvider('initOperationProvider')]
    #[DataProvider('initsOperationProvider')]
    #[DataProvider('interleaveOperationProvider')]
    #[DataProvider('intersectOperationProvider')]
    #[DataProvider('intersectKeysOperationProvider')]
    #[DataProvider('intersperseOperationProvider')]
    #[DataProvider('jsonSerializeOperationProvider')]
    #[DataProvider('keysOperationProvider')]
    #[DataProvider('limitOperationProvider')]
    #[DataProvider('linesOperationProvider')]
    #[DataProvider('mapOperationProvider')]
    #[DataProvider('mapNOperationProvider')]
    #[DataProvider('matchingOperationProvider')]
    #[DataProvider('mergeOperationProvider')]
    #[DataProvider('normalizeOperationProvider')]
    #[DataProvider('nthOperationProvider')]
    #[DataProvider('packOperationProvider')]
    #[DataProvider('padOperationProvider')]
    #[DataProvider('pairOperationProvider')]
    #[DataProvider('permutateOperationProvider')]
    #[DataProvider('pipeOperationProvider')]
    #[DataProvider('pluckOperationProvider')]
    #[DataProvider('prependOperationProvider')]
    #[DataProvider('productOperationProvider')]
    #[DataProvider('reductionOperationProvider')]
    #[DataProvider('rejectOperationProvider')]
    #[DataProvider('reverseOperationProvider')]
    #[DataProvider('scaleOperationProvider')]
    #[DataProvider('scanLeftOperationProvider')]
    #[DataProvider('scanLeft1OperationProvider')]
    #[DataProvider('scanRightOperationProvider')]
    #[DataProvider('scanRight1OperationProvider')]
    #[DataProvider('shuffleOperationProvider')]
    #[DataProvider('sinceOperationProvider')]
    #[DataProvider('sliceOperationProvider')]
    #[DataProvider('slidingOperationProvider')]
    #[DataProvider('sortOperationProvider')]
    #[DataProvider('splitOperationProvider')]
    #[DataProvider('squashOperationProvider')]
    #[DataProvider('strictOperationProvider')]
    #[DataProvider('tailOperationProvider')]
    #[DataProvider('tailsOperationProvider')]
    #[DataProvider('takeWhileOperationProvider')]
    #[DataProvider('transposeOperationProvider')]
    #[DataProvider('unpackOperationProvider')]
    #[DataProvider('unpairOperationProvider')]
    #[DataProvider('untilOperationProvider')]
    #[DataProvider('unwindowOperationProvider')]
    #[DataProvider('unwrapOperationProvider')]
    #[DataProvider('unzipOperationProvider')]
    #[DataProvider('whenOperationProvider')]
    #[DataProvider('windowOperationProvider')]
    #[DataProvider('wordsOperationProvider')]
    #[DataProvider('wrapOperationProvider')]
    #[DataProvider('zipOperationProvider')]
    public function testGeneric(
        string $operation,
        array $parameters,
        iterable $actual,
        iterable $expected,
        int $limit = 0,
    ): void {
        $actual = Collection::fromIterable($actual)->{$operation}(...$parameters);

        if (0 !== $limit) {
            $actual = $actual->limit($limit);
        }

        $this::assertIdenticalIterable(
            $expected,
            $actual
        );
    }

    #[DataProvider('compareOperationProvider')]
    #[DataProvider('containsOperationProvider')]
    #[DataProvider('countOperationProvider')]
    #[DataProvider('currentOperationProvider')]
    #[DataProvider('equalsOperationProvider')]
    #[DataProvider('everyOperationProvider')]
    #[DataProvider('falsyOperationProvider')]
    #[DataProvider('findOperationProvider')]
    #[DataProvider('firstOperationProvider')]
    #[DataProvider('foldLeftOperationProvider')]
    #[DataProvider('foldLeft1OperationProvider')]
    #[DataProvider('foldRightOperationProvider')]
    #[DataProvider('foldRight1OperationProvider')]
    #[DataProvider('getOperationProvider')]
    #[DataProvider('hasOperationProvider')]
    #[DataProvider('headOperationProvider')]
    #[DataProvider('implodeOperationProvider')]
    #[DataProvider('isEmptyOperationProvider')]
    #[DataProvider('isNotEmptyOperationProvider')]
    #[DataProvider('keyOperationProvider')]
    #[DataProvider('lastOperationProvider')]
    #[DataProvider('matchOperationProvider')]
    #[DataProvider('maxOperationProvider')]
    #[DataProvider('minOperationProvider')]
    #[DataProvider('nullsyOperationProvider')]
    #[DataProvider('reduceOperationProvider')]
    #[DataProvider('sameOperationProvider')]
    #[DataProvider('truthyOperationProvider')]
    #[DataProvider('unlinesOperationProvider')]
    #[DataProvider('unwordsOperationProvider')]
    public function testGenericScalar(
        string $operation,
        array $parameters,
        iterable $actual,
        mixed $expected,
    ): void {
        self::assertSame(
            $expected,
            Collection::fromIterable($actual)->{$operation}(...$parameters)
        );
    }

    #[DataProvider('countInOperationProvider')]
    public function testOperationWithSideEffects(
        callable $test,
        string $operation,
        array $parameters,
        iterable $actual,
        mixed $expected,
    ): void {
        self::assertSame(
            $expected,
            $test($operation, $parameters, $actual, $expected)
        );
    }
}
