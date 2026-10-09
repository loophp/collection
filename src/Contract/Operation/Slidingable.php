<?php

declare(strict_types=1);

namespace loophp\collection\Contract\Operation;

use loophp\collection\Contract\Collection;

/**
 * @template TKey
 * @template T
 */
interface Slidingable
{
    /**
     * Yield fixed-size sliding windows of `$size` elements, advancing by `$step` elements
     * between consecutive windows.
     *
     * Unlike `window`, only complete windows of exact length `$size` are yielded.
     *
     * @see https://loophp-collection.readthedocs.io/en/stable/pages/api.html#sliding
     *
     * @return Collection<int, non-empty-list<T>>
     */
    public function sliding(int $size, int $step = 1): Collection;
}
