<?php

declare(strict_types=1);

namespace loophp\collection\Utils;

use function count;
use function is_bool;
use function is_float;
use function is_int;
use function is_nan;
use function is_object;
use function is_string;
use function pack;
use function spl_object_id;

/**
 * Insertion-order preserving O(1) strict (===) frequency counter supporting all PHP types.
 *
 * @internal
 *
 * @template T
 */
final class StrictFrequencyMap
{
    /**
     * @var array<int, array{0: int, 1: T}>
     */
    private array $entries = [];

    private ?int $falseIdx = null;

    /**
     * @var array<string, int>
     */
    private array $floatIdx = [];

    /**
     * @var array<int, int>
     */
    private array $intIdx = [];

    private ?int $nullIdx = null;

    /**
     * @var array<int, int>
     */
    private array $objIdx = [];

    /**
     * @var list<int>
     */
    private array $otherIdxs = [];

    /**
     * @var array<array-key, int>
     */
    private array $strIdx = [];

    private ?int $trueIdx = null;

    /**
     * @return array<int, array{0: int, 1: T}>
     */
    public function entries(): array
    {
        return $this->entries;
    }

    /**
     * @param T $value
     *
     * @psalm-suppress PossiblyUnusedReturnValue
     */
    public function increment(mixed $value): int
    {
        if (is_int($value)) {
            if (isset($this->intIdx[$value])) {
                return ++$this->entries[$this->intIdx[$value]][0];
            }

            $this->intIdx[$value] = count($this->entries);
            $this->entries[] = [1, $value];

            return 1;
        }

        if (is_string($value)) {
            if (isset($this->strIdx[$value])) {
                return ++$this->entries[$this->strIdx[$value]][0];
            }

            $this->strIdx[$value] = count($this->entries);
            $this->entries[] = [1, $value];

            return 1;
        }

        if (is_object($value)) {
            $id = spl_object_id($value);

            if (isset($this->objIdx[$id])) {
                return ++$this->entries[$this->objIdx[$id]][0];
            }

            $this->objIdx[$id] = count($this->entries);
            $this->entries[] = [1, $value];

            return 1;
        }

        if (null === $value) {
            if (null !== $this->nullIdx) {
                return ++$this->entries[$this->nullIdx][0];
            }

            $this->nullIdx = count($this->entries);
            $this->entries[] = [1, $value];

            return 1;
        }

        if (is_bool($value)) {
            if ($value) {
                if (null !== $this->trueIdx) {
                    return ++$this->entries[$this->trueIdx][0];
                }

                $this->trueIdx = count($this->entries);
                $this->entries[] = [1, $value];

                return 1;
            }

            if (null !== $this->falseIdx) {
                return ++$this->entries[$this->falseIdx][0];
            }

            $this->falseIdx = count($this->entries);
            $this->entries[] = [1, $value];

            return 1;
        }

        if (is_float($value)) {
            if (is_nan($value)) {
                $this->entries[] = [1, $value];

                return 1;
            }

            $key = pack('d', 0.0 === $value ? 0.0 : $value);

            if (isset($this->floatIdx[$key])) {
                return ++$this->entries[$this->floatIdx[$key]][0];
            }

            $this->floatIdx[$key] = count($this->entries);
            $this->entries[] = [1, $value];

            return 1;
        }

        foreach ($this->otherIdxs as $idx) {
            if ($this->entries[$idx][1] === $value) {
                return ++$this->entries[$idx][0];
            }
        }

        $this->otherIdxs[] = count($this->entries);
        $this->entries[] = [1, $value];

        return 1;
    }
}
