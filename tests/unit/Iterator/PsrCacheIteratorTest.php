<?php

declare(strict_types=1);

namespace tests\loophp\collection\Iterator;

use ArrayIterator;
use Generator;
use loophp\collection\Iterator\PsrCacheIterator;
use PHPUnit\Framework\TestCase;
use Psr\Cache\CacheItemInterface;
use Psr\Cache\CacheItemPoolInterface;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\Cache\CacheItem;

/**
 * @internal
 *
 * @coversDefaultClass \loophp\collection\Iterator
 */
final class PsrCacheIteratorTest extends TestCase
{
    public function testCacheData(): void
    {
        $cache = $this->createMock(CacheItemPoolInterface::class);
        $it = new ArrayIterator(range('a', 'e'));

        $iterator = new PsrCacheIterator($it, $cache);

        $cacheItem = new CacheItem();
        $cacheItem->set('a');

        $cache
            ->method('save', $cacheItem)
            ->willReturn(true);

        $cache
            ->method('getItem', 0)
            ->willReturn($cacheItem);

        $cache
            ->method('hasItem', 0)
            ->willReturn(true);

        $iterator->rewind();

        self::assertSame('a', $iterator->current());

        $iterator->rewind();

        self::assertSame('a', $iterator->current());

        $cacheItem = new CacheItem();
        $cacheItem->set('b');

        $cache
            ->method('save', $cacheItem)
            ->willReturn(true);

        $cache
            ->method('getItem', 1)
            ->willReturn($cacheItem);

        $cache
            ->method('hasItem', 1)
            ->willReturn(false);

        $iterator->next();

        self::assertSame('b', $iterator->current());
    }

    public function testReiterateExhaustedGeneratorFromCache(): void
    {
        $generator = (static function (): Generator {
            yield 'k1' => 'v1';

            yield 'k2' => 'v2';
        })();

        $iterator = new PsrCacheIterator($generator, new ArrayAdapter());

        // First pass: consumes and exhausts the underlying generator while populating the cache.
        $firstPass = [];

        foreach ($iterator as $key => $value) {
            self::assertTrue($iterator->valid());
            $firstPass[$key] = $value;
        }

        self::assertSame(['k1' => 'v1', 'k2' => 'v2'], $firstPass);
        self::assertFalse($generator->valid());

        // Second pass: underlying generator is exhausted, so valid() serves entries from cache.
        $iterator->rewind();
        self::assertTrue($iterator->valid());
        self::assertTrue($iterator->valid());
        self::assertSame('k1', $iterator->key());
        self::assertSame('v1', $iterator->current());

        $iterator->next();
        self::assertTrue($iterator->valid());
        self::assertSame('k2', $iterator->key());
        self::assertSame('v2', $iterator->current());

        $iterator->next();
        self::assertFalse($iterator->valid());
    }

    public function testValid(): void
    {
        // Empty iterator with empty cache is immediately invalid.
        $emptyIterator = new PsrCacheIterator(new ArrayIterator([]), new ArrayAdapter());
        self::assertFalse($emptyIterator->valid());

        // Track PSR-6 getItem calls to verify the in-memory cachedKey/cachedTuple fast paths.
        $pool = new ArrayAdapter();
        $getItemCalls = 0;
        $countingCache = new class($pool, $getItemCalls) implements CacheItemPoolInterface {
            public function __construct(
                private ArrayAdapter $inner,
                private int &$getItemCalls
            ) {}

            public function clear(): bool
            {
                return $this->inner->clear();
            }

            public function commit(): bool
            {
                return $this->inner->commit();
            }

            public function deleteItem(string $key): bool
            {
                return $this->inner->deleteItem($key);
            }

            public function deleteItems(array $keys): bool
            {
                return $this->inner->deleteItems($keys);
            }

            public function getItem(string $key): CacheItemInterface
            {
                ++$this->getItemCalls;

                return $this->inner->getItem($key);
            }

            public function getItems(array $keys = []): iterable
            {
                return $this->inner->getItems($keys);
            }

            public function hasItem(string $key): bool
            {
                return $this->inner->hasItem($key);
            }

            public function save(CacheItemInterface $item): bool
            {
                return $this->inner->save($item);
            }

            public function saveDeferred(CacheItemInterface $item): bool
            {
                return $this->inner->saveDeferred($item);
            }
        };

        $generator = (static function (): Generator {
            yield 'a' => 1;
        })();

        $iterator = new PsrCacheIterator($generator, $countingCache);

        // Underlying iterator is valid: valid() returns true without hitting the cache pool.
        self::assertTrue($iterator->valid());
        self::assertSame(0, $getItemCalls);

        // Reading current() populates both the pool and the in-memory tuple for key 0.
        self::assertSame(1, $iterator->current());
        self::assertSame(1, $getItemCalls);

        // Calling valid() again on the same key hits the in-memory cachedKey fast path.
        self::assertTrue($iterator->valid());
        self::assertSame(1, $getItemCalls);

        // Advance past the end: generator is exhausted and key 1 is not cached.
        $iterator->next();
        self::assertFalse($generator->valid());
        self::assertFalse($iterator->valid());
        self::assertSame(2, $getItemCalls);

        // Rewind: generator is still exhausted, so valid() loads key 0 from the PSR-6 pool
        // and caches it in memory so subsequent valid()/key()/current() calls hit memory only.
        $iterator->rewind();
        self::assertTrue($iterator->valid());
        self::assertSame(3, $getItemCalls);

        self::assertTrue($iterator->valid());
        self::assertSame('a', $iterator->key());
        self::assertSame(1, $iterator->current());
        self::assertSame(3, $getItemCalls);
    }
}
