<?php

declare(strict_types=1);

namespace loophp\collection\Utils;

use function in_array;
use function is_bool;
use function is_float;
use function is_int;
use function is_nan;
use function is_object;
use function is_string;
use function pack;
use function spl_object_id;

/**
 * O(1) strict (===) membership set supporting all PHP types.
 *
 * @internal
 */
final class StrictSet
{
    /**
     * @var array<string, true>
     */
    private array $floats = [];

    private bool $hasFalse = false;

    private bool $hasNull = false;

    private bool $hasTrue = false;

    /**
     * @var array<int, true>
     */
    private array $ints = [];

    /**
     * Strong references keep spl_object_id() unique for the lifetime of the set.
     *
     * @var array<int, object>
     */
    private array $objects = [];

    /**
     * @var list<mixed>
     */
    private array $others = [];

    /**
     * @var array<array-key, true>
     */
    private array $strings = [];

    /**
     * Adds $value to the set if not already present.
     * Returns true if newly added, false if already present.
     */
    public function add(mixed $value): bool
    {
        if (is_int($value)) {
            if (isset($this->ints[$value])) {
                return false;
            }

            $this->ints[$value] = true;

            return true;
        }

        if (is_string($value)) {
            if (isset($this->strings[$value])) {
                return false;
            }

            $this->strings[$value] = true;

            return true;
        }

        if (is_object($value)) {
            $id = spl_object_id($value);

            if (isset($this->objects[$id])) {
                return false;
            }

            $this->objects[$id] = $value;

            return true;
        }

        if (null === $value) {
            if ($this->hasNull) {
                return false;
            }

            $this->hasNull = true;

            return true;
        }

        if (is_bool($value)) {
            if ($value) {
                if ($this->hasTrue) {
                    return false;
                }

                $this->hasTrue = true;

                return true;
            }

            if ($this->hasFalse) {
                return false;
            }

            $this->hasFalse = true;

            return true;
        }

        if (is_float($value)) {
            if (is_nan($value)) {
                return true;
            }

            $key = pack('d', 0.0 === $value ? 0.0 : $value);

            if (isset($this->floats[$key])) {
                return false;
            }

            $this->floats[$key] = true;

            return true;
        }

        if (in_array($value, $this->others, true)) {
            return false;
        }

        $this->others[] = $value;

        return true;
    }

    /**
     * @template T
     *
     * @param iterable<mixed, T> $values
     */
    public static function fromIterable(iterable $values): self
    {
        $set = new self();

        foreach ($values as $value) {
            $set->add($value);
        }

        return $set;
    }

    public function has(mixed $value): bool
    {
        if (is_int($value)) {
            return isset($this->ints[$value]);
        }

        if (is_string($value)) {
            return isset($this->strings[$value]);
        }

        if (is_object($value)) {
            return isset($this->objects[spl_object_id($value)]);
        }

        if (null === $value) {
            return $this->hasNull;
        }

        if (is_bool($value)) {
            return $value ? $this->hasTrue : $this->hasFalse;
        }

        if (is_float($value)) {
            if (is_nan($value)) {
                return false;
            }

            return isset($this->floats[pack('d', 0.0 === $value ? 0.0 : $value)]);
        }

        return in_array($value, $this->others, true);
    }
}
