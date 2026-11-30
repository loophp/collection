<?php

declare(strict_types=1);

namespace loophp\collection;

use Closure;
use Doctrine\Common\Collections\Criteria;
use Generator;
use loophp\collection\Contract\Collection as CollectionInterface;
use loophp\collection\Contract\Operation;
use Psr\Cache\CacheItemPoolInterface;
use Traversable;

use const E_USER_DEPRECATED;
use const INF;
use const PHP_INT_MAX;

/**
 * @template TKey
 * @template T
 *
 * @immutable
 *
 * @psalm-consistent-constructor
 *
 * @psalm-consistent-templates
 *
 * @implements \loophp\collection\Contract\Collection<TKey, T>
 */
abstract class CollectionDecorator implements CollectionInterface
{
    /**
     * @param CollectionInterface<TKey, T> $innerCollection
     */
    public function __construct(protected CollectionInterface $innerCollection) {}

    public function all(bool $normalize = true): array
    {
        return $this->innerCollection->all($normalize);
    }

    /**
     * @template U
     *
     * @param U ...$items
     *
     * @return static<int|TKey, T|U>
     */
    public function append(mixed ...$items): static
    {
        return new static($this->innerCollection->append(...$items));
    }

    public function apply(callable ...$callbacks): static
    {
        return new static($this->innerCollection->apply(...$callbacks));
    }

    /**
     * @template UKey
     * @template U
     *
     * @param callable(TKey, T, iterable<TKey, T>): UKey $callbackForKeys
     * @param callable(T, TKey, iterable<TKey, T>): U    $callbackForValues
     *
     * @return static<UKey, U>
     */
    public function associate(
        ?callable $callbackForKeys = null,
        ?callable $callbackForValues = null,
    ): static {
        return new static($this->innerCollection->associate($callbackForKeys, $callbackForValues));
    }

    /**
     * @template U
     *
     * @param callable(T, TKey, iterable<TKey, T>): U $callback
     *
     * @return static<TKey, U>
     */
    public function asyncMap(callable $callback): static
    {
        @trigger_error(
            'The `asyncMap` method has been removed. Use `map` instead.',
            E_USER_DEPRECATED
        );

        return $this->map($callback);
    }

    /**
     * @param callable(mixed, TKey, iterable<TKey, T>): mixed ...$callbacks
     *
     * @return static<TKey, mixed>
     */
    public function asyncMapN(callable ...$callbacks): static
    {
        @trigger_error(
            'The `asyncMapN` method has been removed. Use `mapN` instead.',
            E_USER_DEPRECATED
        );

        return $this->mapN(...$callbacks);
    }

    /**
     * @return static<int, float>
     */
    public function averages(): static
    {
        return new static($this->innerCollection->averages());
    }

    public function cache(?CacheItemPoolInterface $cache = null): static
    {
        return new static($this->innerCollection->cache($cache));
    }

    /**
     * @return static<int, non-empty-list<T>>
     */
    public function chunk(int ...$sizes): static
    {
        return new static($this->innerCollection->chunk(...$sizes));
    }

    public function coalesce(): static
    {
        return new static($this->innerCollection->coalesce());
    }

    public function collapse(): static
    {
        return new static($this->innerCollection->collapse());
    }

    /**
     * @return static<int, mixed>
     */
    public function column(mixed $column): static
    {
        return new static($this->innerCollection->column($column));
    }

    public function combinate(?int $length = null): static
    {
        return new static($this->innerCollection->combinate($length));
    }

    /**
     * @template U
     *
     * @param U ...$keys
     *
     * @return static<U|null, T|null>
     */
    public function combine(mixed ...$keys): static
    {
        return new static($this->innerCollection->combine(...$keys));
    }

    public function compact(mixed ...$values): static
    {
        return new static($this->innerCollection->compact(...$values));
    }

    public function compare(callable $comparator, $default = null): mixed
    {
        return $this->innerCollection->compare($comparator, $default);
    }

    public function contains(mixed ...$values): bool
    {
        return $this->innerCollection->contains(...$values);
    }

    public function countIn(int &$counter): static
    {
        return new static($this->innerCollection->countIn($counter));
    }

    public function current(int $index = 0, $default = null): mixed
    {
        return $this->innerCollection->current($index, $default);
    }

    public function cycle(): static
    {
        return new static($this->innerCollection->cycle());
    }

    public function dedupe(?callable $comparatorCallback = null, ?callable $accessorCallback = null): static
    {
        return new static($this->innerCollection->dedupe($comparatorCallback, $accessorCallback));
    }

    public function diff(mixed ...$values): static
    {
        return new static($this->innerCollection->diff(...$values));
    }

    public function diffKeys(mixed ...$keys): static
    {
        return new static($this->innerCollection->diffKeys(...$keys));
    }

    /**
     * @return static<int, float|int<0,1>>
     */
    public function dispersion(): static
    {
        return new static($this->innerCollection->dispersion());
    }

    public function distinct(?callable $comparatorCallback = null, ?callable $accessorCallback = null): static
    {
        return new static($this->innerCollection->distinct($comparatorCallback, $accessorCallback));
    }

    public function drop(int $count): static
    {
        return new static($this->innerCollection->drop($count));
    }

    public function dropWhile(callable ...$callbacks): static
    {
        return new static($this->innerCollection->dropWhile(...$callbacks));
    }

    public function dump(string $name = '', int $size = 1, ?Closure $closure = null): static
    {
        return new static($this->innerCollection->dump($name, $size, $closure));
    }

    public function duplicate(?callable $comparatorCallback = null, ?callable $accessorCallback = null): static
    {
        return new static($this->innerCollection->duplicate($comparatorCallback, $accessorCallback));
    }

    public static function empty(): static
    {
        return new static(Collection::empty());
    }

    /**
     * @return static<int, int<0,1>|float>
     */
    public function entropy(): static
    {
        return new static($this->innerCollection->entropy());
    }

    public function equals(iterable $other): bool
    {
        return $this->innerCollection->equals($other);
    }

    public function every(callable ...$callbacks): bool
    {
        return $this->innerCollection->every(...$callbacks);
    }

    /**
     * @return static<int, list<T>>
     */
    public function explode(mixed ...$explodes): static
    {
        return new static($this->innerCollection->explode(...$explodes));
    }

    public function falsy(): bool
    {
        return $this->innerCollection->falsy();
    }

    public function filter(callable ...$callbacks): static
    {
        return new static($this->innerCollection->filter(...$callbacks));
    }

    public function find($default = null, callable ...$callbacks): mixed
    {
        return $this->innerCollection->find($default, ...$callbacks);
    }

    public function first($default = null): mixed
    {
        return $this->innerCollection->first($default);
    }

    /**
     * @template UKey
     * @template U
     *
     * @param callable(T, TKey, iterable<TKey, T>): iterable<UKey, U> $callback
     *
     * @return static<UKey, U>
     */
    public function flatMap(callable $callback): static
    {
        return new static($this->innerCollection->flatMap($callback));
    }

    public function flatten(int $depth = PHP_INT_MAX): static
    {
        return new static($this->innerCollection->flatten($depth));
    }

    /**
     * @return static<T, TKey>
     */
    public function flip(): static
    {
        return new static($this->innerCollection->flip());
    }

    public function foldLeft(callable $callback, $initial): mixed
    {
        return $this->innerCollection->foldLeft($callback, $initial);
    }

    public function foldLeft1(callable $callback): mixed
    {
        return $this->innerCollection->foldLeft1($callback);
    }

    public function foldRight(callable $callback, $initial): mixed
    {
        return $this->innerCollection->foldRight($callback, $initial);
    }

    public function foldRight1(callable $callback): mixed
    {
        return $this->innerCollection->foldRight1($callback);
    }

    public function forget(mixed ...$keys): static
    {
        return new static($this->innerCollection->forget(...$keys));
    }

    /**
     * @return static<int, T>
     */
    public function frequency(): static
    {
        return new static($this->innerCollection->frequency());
    }

    /**
     * @template UKey
     * @template U
     *
     * @param callable(mixed ...$parameters): iterable<UKey, U> $callable
     * @param iterable<int, mixed>                              $parameters
     *
     * @return static<UKey, U>
     */
    public static function fromCallable(callable $callable, iterable $parameters = []): static
    {
        return new static(Collection::fromCallable($callable, $parameters));
    }

    /**
     * @param Closure(resource): mixed $consumer
     *
     * @return static<int, string|mixed>
     */
    public static function fromFile(string $filepath, ?Closure $consumer = null): static
    {
        return new static(Collection::fromFile($filepath, $consumer));
    }

    public static function fromGenerator(Generator $generator): static
    {
        return new static(Collection::fromGenerator($generator));
    }

    /**
     * @template UKey
     * @template U
     *
     * @param iterable<UKey, U> $iterable
     *
     * @return static<UKey, U>
     */
    public static function fromIterable(iterable $iterable): static
    {
        return new static(Collection::fromIterable($iterable));
    }

    /**
     * @param resource $resource
     *
     * @return static<int, string>
     */
    public static function fromResource($resource): static
    {
        return new static(Collection::fromResource($resource));
    }

    /**
     * @return static<int, string>
     */
    public static function fromString(string $string, string $delimiter = ''): static
    {
        return new static(Collection::fromString($string, $delimiter));
    }

    public function get(mixed $key, $default = null): mixed
    {
        return $this->innerCollection->get($key, $default);
    }

    /**
     * @return Traversable<TKey, T>
     */
    public function getIterator(): Traversable
    {
        return $this->innerCollection->getIterator();
    }

    /**
     * @return static<int, list<T>>
     */
    public function group(): static
    {
        return new static($this->innerCollection->group());
    }

    /**
     * @param callable(T, TKey): array-key $callback
     *
     * @return static<array-key, non-empty-list<T>>
     */
    public function groupBy(callable $callback): static
    {
        return new static($this->innerCollection->groupBy($callback));
    }

    public function has(callable ...$callbacks): bool
    {
        return $this->innerCollection->has(...$callbacks);
    }

    public function head($default = null): mixed
    {
        return $this->innerCollection->head($default);
    }

    public function ifThenElse(callable $condition, callable $then, ?callable $else = null): static
    {
        return new static($this->innerCollection->ifThenElse($condition, $then, $else));
    }

    public function implode(string $glue = ''): string
    {
        return $this->innerCollection->implode($glue);
    }

    public function init(): static
    {
        return new static($this->innerCollection->init());
    }

    /**
     * @return static<int, list<array{0: TKey, 1: T}>>
     */
    public function inits(): static
    {
        return new static($this->innerCollection->inits());
    }

    /**
     * @template UKey
     * @template U
     *
     * @param iterable<UKey, U> ...$iterables
     *
     * @return static<TKey|UKey, T|U>
     */
    public function interleave(iterable ...$iterables): static
    {
        return new static($this->innerCollection->interleave(...$iterables));
    }

    public function intersect(mixed ...$values): static
    {
        return new static($this->innerCollection->intersect(...$values));
    }

    public function intersectKeys(mixed ...$keys): static
    {
        return new static($this->innerCollection->intersectKeys(...$keys));
    }

    /**
     * @template U
     *
     * @param U $element
     *
     * @return static<TKey, T|U>
     */
    public function intersperse(mixed $element, int $every = 1, int $startAt = 0): static
    {
        return new static($this->innerCollection->intersperse($element, $every, $startAt));
    }

    public function isEmpty(): bool
    {
        return $this->innerCollection->isEmpty();
    }

    public function isNotEmpty(): bool
    {
        return $this->innerCollection->isNotEmpty();
    }

    public function key(int $index = 0): mixed
    {
        return $this->innerCollection->key($index);
    }

    /**
     * @return static<int, TKey>
     */
    public function keys(): static
    {
        return new static($this->innerCollection->keys());
    }

    public function last($default = null): mixed
    {
        return $this->innerCollection->last($default);
    }

    public function limit(int $count = -1, int $offset = 0): static
    {
        return new static($this->innerCollection->limit($count, $offset));
    }

    /**
     * @return static<int, string>
     */
    public function lines(): static
    {
        return new static($this->innerCollection->lines());
    }

    /**
     * @template U
     *
     * @param callable(T, TKey, iterable<TKey, T>): U $callback
     *
     * @return static<TKey, U>
     */
    public function map(callable $callback): static
    {
        return new static($this->innerCollection->map($callback));
    }

    /**
     * @param callable(mixed, TKey, iterable<TKey, T>): mixed ...$callbacks
     *
     * @return static<TKey, mixed>
     */
    public function mapN(callable ...$callbacks): static
    {
        return new static($this->innerCollection->mapN(...$callbacks));
    }

    public function match(callable $callback, ?callable $matcher = null): bool
    {
        return $this->innerCollection->match($callback, $matcher);
    }

    public function matching(Criteria $criteria): static
    {
        return new static($this->innerCollection->matching($criteria));
    }

    public function max($default = null): mixed
    {
        return $this->innerCollection->max($default);
    }

    /**
     * @template U
     *
     * @param iterable<U> ...$sources
     *
     * @return static<TKey, T|U>
     */
    public function merge(iterable ...$sources): static
    {
        return new static($this->innerCollection->merge(...$sources));
    }

    public function min($default = null): mixed
    {
        return $this->innerCollection->min($default);
    }

    /**
     * @return static<int, T>
     */
    public function normalize(): static
    {
        return new static($this->innerCollection->normalize());
    }

    public function nth(int $step, int $offset = 0): static
    {
        return new static($this->innerCollection->nth($step, $offset));
    }

    public function nullsy(): bool
    {
        return $this->innerCollection->nullsy();
    }

    /**
     * @return static<int, array{0: TKey, 1: T}>
     */
    public function pack(): static
    {
        return new static($this->innerCollection->pack());
    }

    /**
     * @template U
     *
     * @param U $value
     *
     * @return static<int|TKey, T|U>
     */
    public function pad(int $size, mixed $value): static
    {
        return new static($this->innerCollection->pad($size, $value));
    }

    /**
     * @return static<T, T|null>
     */
    public function pair(): static
    {
        return new static($this->innerCollection->pair());
    }

    /**
     * @param callable(T, TKey, iterable<TKey, T>): bool ...$callbacks
     *
     * @return static<int, Collection<TKey, T>>
     */
    public function partition(callable ...$callbacks): static
    {
        return new static($this->innerCollection->partition(...$callbacks));
    }

    public function permutate(): static
    {
        return new static($this->innerCollection->permutate());
    }

    public function pipe(callable ...$callbacks): static
    {
        return new static($this->innerCollection->pipe(...$callbacks));
    }

    /**
     * @param array<int, string>|array-key $pluck
     *
     * @return static<int, iterable<int, T>|T>
     */
    public function pluck(mixed $pluck, mixed $default = null): static
    {
        return new static($this->innerCollection->pluck($pluck, $default));
    }

    /**
     * @template U
     *
     * @param U ...$items
     *
     * @return static<int|TKey, T|U>
     */
    public function prepend(mixed ...$items): static
    {
        return new static($this->innerCollection->prepend(...$items));
    }

    /**
     * @template UKey
     * @template U
     *
     * @param iterable<UKey, U> ...$iterables
     *
     * @return static<TKey, list<T|U>>
     */
    public function product(iterable ...$iterables): static
    {
        return new static($this->innerCollection->product(...$iterables));
    }

    public function random(int $size = 1, ?int $seed = null): static
    {
        return new static($this->innerCollection->random($size, $seed));
    }

    public static function range(float $start = 0.0, float $end = INF, float $step = 1.0): CollectionInterface
    {
        return new static(Collection::range($start, $end, $step));
    }

    public function reduce(callable $callback, mixed $initial = null): mixed
    {
        return $this->innerCollection->reduce($callback, $initial);
    }

    /**
     * @template V
     *
     * @param callable(V, T, TKey, iterable<TKey, T>): V $callback
     * @param V                                          $initial
     *
     * @return static<TKey|int, V>
     */
    public function reduction(callable $callback, mixed $initial = null): static
    {
        return new static($this->innerCollection->reduction($callback, $initial));
    }

    public function reject(callable ...$callbacks): static
    {
        return new static($this->innerCollection->reject(...$callbacks));
    }

    /**
     * @template U
     *
     * @param U $value
     *
     * @return static<int, U>
     */
    public static function repeat(mixed $value, int $times = -1): static
    {
        return new static(Collection::repeat($value, $times));
    }

    public function reverse(): static
    {
        return new static($this->innerCollection->reverse());
    }

    public function rsample(float $probability): static
    {
        return new static($this->innerCollection->rsample($probability));
    }

    public function same(iterable $other, ?callable $comparatorCallback = null): bool
    {
        return $this->innerCollection->same($other, $comparatorCallback);
    }

    /**
     * @return static<TKey, float|int>
     */
    public function scale(
        float $lowerBound,
        float $upperBound,
        float $wantedLowerBound = 0.0,
        float $wantedUpperBound = 1.0,
        float $base = 0.0,
    ): static {
        return new static($this->innerCollection->scale($lowerBound, $upperBound, $wantedLowerBound, $wantedUpperBound, $base));
    }

    /**
     * @template V
     *
     * @param callable(V, T, TKey, iterable<TKey, T>): V $callback
     * @param V                                          $initial
     *
     * @return static<TKey|int, V>
     */
    public function scanLeft(callable $callback, mixed $initial): static
    {
        return new static($this->innerCollection->scanLeft($callback, $initial));
    }

    /**
     * @template V
     *
     * @phpstan-param callable((T|V), T, TKey, iterable<TKey, T>): V $callback
     *
     * @psalm-param callable((T|V), T, TKey, iterable<TKey, T>): (T|V) $callback
     *
     * @return static<TKey|int, T|V>
     */
    public function scanLeft1(callable $callback): static
    {
        return new static($this->innerCollection->scanLeft1($callback));
    }

    /**
     * @template V
     *
     * @param callable(V, T, TKey, iterable<TKey, T>): V $callback
     * @param V                                          $initial
     *
     * @return static<TKey|int, V>
     */
    public function scanRight(callable $callback, mixed $initial): static
    {
        return new static($this->innerCollection->scanRight($callback, $initial));
    }

    /**
     * @template V
     *
     * @phpstan-param callable((T|V), T, TKey, iterable<TKey, T>): V $callback
     *
     * @psalm-param callable((T|V), T, TKey, iterable<TKey, T>): (T|V) $callback
     *
     * @return static<TKey|int, T|V>
     */
    public function scanRight1(callable $callback): static
    {
        return new static($this->innerCollection->scanRight1($callback));
    }

    public function shuffle(?int $seed = null): static
    {
        return new static($this->innerCollection->shuffle($seed));
    }

    public function since(callable ...$callbacks): static
    {
        return new static($this->innerCollection->since(...$callbacks));
    }

    public function slice(int $offset, int $length = -1): static
    {
        return new static($this->innerCollection->slice($offset, $length));
    }

    /**
     * @return static<int, non-empty-list<T>>
     */
    public function sliding(int $size, int $step = 1): static
    {
        return new static($this->innerCollection->sliding($size, $step));
    }

    public function sort(int $type = Operation\Sortable::BY_VALUES, callable|Closure|null $callback = null): static
    {
        return new static($this->innerCollection->sort($type, $callback));
    }

    /**
     * @param callable(T, TKey, iterable<TKey, T>): bool ...$callbacks
     *
     * @return static<int, Collection<TKey, T>>
     */
    public function span(callable ...$callbacks): static
    {
        return new static($this->innerCollection->span(...$callbacks));
    }

    /**
     * @return static<int, list<T>>
     */
    public function split(int $type = Operation\Splitable::BEFORE, callable ...$callbacks): static
    {
        return new static($this->innerCollection->split($type, ...$callbacks));
    }

    public function squash(): static
    {
        return new static($this->innerCollection->squash());
    }

    public function strict(?callable $callback = null): static
    {
        return new static($this->innerCollection->strict($callback));
    }

    public function tail(): static
    {
        return new static($this->innerCollection->tail());
    }

    /**
     * @return static<int, list<T>>
     */
    public function tails(): static
    {
        return new static($this->innerCollection->tails());
    }

    public function takeWhile(callable ...$callbacks): static
    {
        return new static($this->innerCollection->takeWhile(...$callbacks));
    }

    public function tap(callable ...$callbacks): static
    {
        return new static($this->innerCollection->tap(...$callbacks));
    }

    /**
     * @template U
     *
     * @param callable(int): U|null $callback
     *
     * @return static<int, U>
     */
    public static function times(int $number = 0, ?callable $callback = null): static
    {
        return new static(Collection::times($number, $callback));
    }

    /**
     * @return static<TKey, list<T>>
     */
    public function transpose(): static
    {
        return new static($this->innerCollection->transpose());
    }

    public function truthy(): bool
    {
        return $this->innerCollection->truthy();
    }

    /**
     * @template U
     *
     * @param callable(U...): iterable<array-key, U> $callback
     * @param iterable<array-key, U>                 $parameters
     *
     * @return static<int, iterable<array-key, U>>
     */
    public static function unfold(callable $callback, iterable $parameters = []): static
    {
        return new static(Collection::unfold($callback, $parameters));
    }

    public function unlines(): string
    {
        return $this->innerCollection->unlines();
    }

    public function unpack(): static
    {
        return new static($this->innerCollection->unpack());
    }

    /**
     * @return static<int, TKey|T>
     */
    public function unpair(): static
    {
        return new static($this->innerCollection->unpair());
    }

    public function until(callable ...$callbacks): static
    {
        return new static($this->innerCollection->until(...$callbacks));
    }

    public function unwindow(): static
    {
        return new static($this->innerCollection->unwindow());
    }

    public function unwords(): string
    {
        return $this->innerCollection->unwords();
    }

    public function unwrap(): static
    {
        return new static($this->innerCollection->unwrap());
    }

    /**
     * @return static<int, list<T>>
     */
    public function unzip(): static
    {
        return new static($this->innerCollection->unzip());
    }

    public function when(callable $predicate, callable $whenTrue, ?callable $whenFalse = null): static
    {
        return new static($this->innerCollection->when($predicate, $whenTrue, $whenFalse));
    }

    /**
     * @return static<TKey, list<T>>
     */
    public function window(int $size): static
    {
        return new static($this->innerCollection->window($size));
    }

    /**
     * @return static<TKey, string>
     */
    public function words(): static
    {
        return new static($this->innerCollection->words());
    }

    /**
     * @return static<int, array<TKey, T>>
     */
    public function wrap(): static
    {
        return new static($this->innerCollection->wrap());
    }

    /**
     * @template U
     * @template UKey
     *
     * @param iterable<UKey, U> ...$iterables
     *
     * @return static<list<TKey|UKey>, list<T|U>>
     */
    public function zip(iterable ...$iterables): static
    {
        return new static($this->innerCollection->zip(...$iterables));
    }
}
