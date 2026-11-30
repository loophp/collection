<?php

declare(strict_types=1);

namespace loophp\collection\Iterator;

use Iterator;
use Psr\Cache\CacheItemPoolInterface;
use ReturnTypeWillChange;

/**
 * @internal
 *
 * @template TKey
 * @template T
 *
 * @implements Iterator<TKey, T>
 */
final class PsrCacheIterator implements Iterator
{
    private ?int $cachedKey = null;

    /**
     * @var array{0: TKey, 1: T}|null
     */
    private ?array $cachedTuple = null;

    private int $key = 0;

    /**
     * @param Iterator<TKey, T> $iterator
     */
    public function __construct(private Iterator $iterator, private CacheItemPoolInterface $cache) {}

    /**
     * @return T
     */
    #[ReturnTypeWillChange]
    public function current()
    {
        return $this->getTupleFromCache($this->key)[1];
    }

    /**
     * @return TKey
     */
    #[ReturnTypeWillChange]
    public function key()
    {
        return $this->getTupleFromCache($this->key)[0];
    }

    public function next(): void
    {
        // This is mostly for iterator_count().
        $this->getTupleFromCache($this->key++);
        $this->cachedKey = null;
        $this->cachedTuple = null;

        $this->iterator->next();
    }

    public function rewind(): void
    {
        // No call to $this->iterator->rewind() because we do not know if the inner
        // iterator can be rewinded or not.
        $this->key = 0;
        $this->cachedKey = null;
        $this->cachedTuple = null;
    }

    public function valid(): bool
    {
        if ($this->cachedKey === $this->key) {
            return true;
        }

        if ($this->iterator->valid()) {
            return true;
        }

        $item = $this->cache->getItem((string) $this->key);

        if ($item->isHit()) {
            /** @var array{0: TKey, 1: T} $data */
            $data = $item->get();
            $this->cachedKey = $this->key;
            $this->cachedTuple = $data;

            return true;
        }

        return false;
    }

    /**
     * @return array{0: TKey, 1: T}
     *
     * @psalm-suppress MoreSpecificReturnType
     */
    private function getTupleFromCache(int $key): array
    {
        if ($this->cachedKey === $key && null !== $this->cachedTuple) {
            return $this->cachedTuple;
        }

        $item = $this->cache->getItem((string) $key);

        if (false === $item->isHit()) {
            $data = [
                $this->iterator->key(),
                $this->iterator->current(),
            ];
            $item->set($data);

            $this->cache->save($item);
        } else {
            /** @var array{0: TKey, 1: T} $data */
            $data = $item->get();
        }

        $this->cachedKey = $key;
        /** @psalm-suppress PropertyTypeCoercion */
        $this->cachedTuple = $data;

        /** @psalm-suppress LessSpecificReturnStatement */
        return $data;
    }
}
