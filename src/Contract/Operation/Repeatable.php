<?php

declare(strict_types=1);

namespace loophp\collection\Contract\Operation;

use loophp\collection\Contract\Collection;

interface Repeatable
{
    /**
     * Create a collection by repeating a value a given number of times,
     * or indefinitely when `$times` is `-1`.
     *
     * @see https://loophp-collection.readthedocs.io/en/stable/pages/api.html#repeat
     *
     * @template U
     *
     * @param U $value
     *
     * @return Collection<int, U>
     */
    public static function repeat(mixed $value, int $times = -1): Collection;
}
