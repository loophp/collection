<?php

declare(strict_types=1);

namespace loophp\collection;

use ArrayIterator;
use Closure;
use Countable;
use Doctrine\Common\Collections\Criteria;
use Generator;
use JsonSerializable;
use loophp\collection\Contract\Collection as CollectionInterface;
use loophp\collection\Contract\Operation as OperationInterface;
use loophp\collection\Utils\CallbacksArrayReducer;
use loophp\iterators\ResourceIteratorAggregate;
use loophp\iterators\StringIteratorAggregate;
use NoRewindIterator;
use Psr\Cache\CacheItemPoolInterface;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Traversable;

use function array_values;
use function count;
use function is_array;

use const E_USER_DEPRECATED;
use const INF;
use const PHP_INT_MAX;

/**
 * @immutable
 *
 * @template TKey
 * @template T
 *
 * @implements \loophp\collection\Contract\Collection<TKey, T>
 */
final class Collection implements CollectionInterface, JsonSerializable, Countable
{
    /**
     * @var list<callable>
     */
    private readonly array $pipe;

    /**
     * @var (Closure(): iterable<mixed, mixed>)|iterable<mixed, mixed>
     */
    private readonly Closure|iterable $source;

    /**
     * @param list<callable> $pipe
     * @param (Closure(): iterable<mixed, mixed>)|iterable<mixed, mixed> $source
     */
    private function __construct(array $pipe = [], Closure|iterable $source = [])
    {
        $this->pipe = $pipe;
        $this->source = $source;
    }

    public function all(bool $normalize = true): array
    {
        $iterable = $this->execute();

        if (is_array($iterable)) {
            return $normalize ? array_values($iterable) : $iterable;
        }

        return iterator_to_array($iterable, !$normalize);
    }

    public function append(mixed ...$items): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Append())()($items)], $this->source);
    }

    public function apply(callable ...$callbacks): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Apply())()(...$callbacks)], $this->source);
    }

    public function associate(
        ?callable $callbackForKeys = null,
        ?callable $callbackForValues = null
    ): CollectionInterface {
        $defaultCallback = static fn (mixed $carry): mixed => $carry;

        return new self(
            [...$this->pipe, (new Operation\Associate())()($callbackForKeys ?? $defaultCallback)($callbackForValues ?? $defaultCallback)],
            $this->source
        );
    }

    /**
     * @template U
     *
     * @param callable(T, TKey, iterable<TKey, T>): U $callback
     *
     * @return CollectionInterface<TKey, U>
     */
    public function asyncMap(callable $callback): CollectionInterface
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
     * @return CollectionInterface<TKey, mixed>
     */
    public function asyncMapN(callable ...$callbacks): CollectionInterface
    {
        @trigger_error(
            'The `asyncMapN` method has been removed. Use `mapN` instead.',
            E_USER_DEPRECATED
        );

        return $this->mapN(...$callbacks);
    }

    public function averages(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Averages())()], $this->source);
    }

    public function cache(?CacheItemPoolInterface $cache = null): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Cache())()($cache ?? new ArrayAdapter())], $this->source);
    }

    public function chunk(int ...$sizes): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Chunk())()(...$sizes)], $this->source);
    }

    public function coalesce(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Coalesce())()], $this->source);
    }

    public function collapse(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Collapse())()], $this->source);
    }

    public function column(mixed $column): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Column())()($column)], $this->source);
    }

    public function combinate(?int $length = null): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Combinate())()($length)], $this->source);
    }

    public function combine(mixed ...$keys): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Combine())()($keys)], $this->source);
    }

    public function compact(mixed ...$values): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Compact())()($values)], $this->source);
    }

    /**
     * @template V
     *
     * @param callable(T, T, TKey, iterable<TKey, T>): T $comparator
     * @param V $default
     *
     * @return T|V
     */
    public function compare(callable $comparator, $default = null)
    {
        /** @var T|V $value */
        $value = self::firstOrDefault((new Operation\Compare())()($comparator)($this->execute()), $default);

        return $value;
    }

    public function contains(mixed ...$values): bool
    {
        return true === (new Operation\Contains())()($values)($this->execute())->current();
    }

    public function count(): int
    {
        $iterable = $this->execute();

        return is_array($iterable) ? count($iterable) : iterator_count($iterable);
    }

    public function countIn(int &$counter): CollectionInterface
    {
        return new self(
            [
                ...$this->pipe,
                (new Operation\Tap())()(
                    static function () use (&$counter): void {
                        ++$counter;
                    }
                ),
            ],
            $this->source
        );
    }

    /**
     * @template V
     *
     * @param V $default
     *
     * @return T|V
     */
    public function current(int $index = 0, $default = null)
    {
        /** @var T|V $current */
        $current = (new Operation\Current())()($index)($default)($this->execute())->current();

        return $current;
    }

    public function cycle(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Cycle())()], $this->source);
    }

    public function dedupe(?callable $comparatorCallback = null, ?callable $accessorCallback = null): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Dedupe())()($comparatorCallback)($accessorCallback)], $this->source);
    }

    public function diff(mixed ...$values): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Diff())()($values)], $this->source);
    }

    public function diffKeys(mixed ...$keys): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\DiffKeys())()($keys)], $this->source);
    }

    public function dispersion(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Dispersion())()], $this->source);
    }

    public function distinct(?callable $comparatorCallback = null, ?callable $accessorCallback = null): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Distinct())()($comparatorCallback)($accessorCallback)], $this->source);
    }

    public function drop(int $count): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Drop())()($count)], $this->source);
    }

    public function dropWhile(callable ...$callbacks): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\DropWhile())()(...$callbacks)], $this->source);
    }

    public function dump(string $name = '', int $size = 1, ?Closure $closure = null): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Dump())()($name)($size)($closure)], $this->source);
    }

    public function duplicate(?callable $comparatorCallback = null, ?callable $accessorCallback = null): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Duplicate())()($comparatorCallback)($accessorCallback)], $this->source);
    }

    /**
     * @template UKey
     * @template U
     *
     * @return CollectionInterface<UKey, U>&self<UKey, U>
     */
    public static function empty(): CollectionInterface
    {
        return self::fromIterable([]);
    }

    public function entropy(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Entropy())()], $this->source);
    }

    public function equals(iterable $other): bool
    {
        return true === (new Operation\Equals())()($other)($this->execute())->current();
    }

    public function every(callable ...$callbacks): bool
    {
        $callback = 1 === count($callbacks) ?
            $callbacks[0] :
            CallbacksArrayReducer::or()($callbacks);

        return true === (new Operation\Every())()(
            static fn (int $index, mixed $value, mixed $key, iterable $iterable): bool => $callback($value, $key, $iterable)
        )($this->execute())->current();
    }

    public function explode(mixed ...$explodes): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Explode())()($explodes)], $this->source);
    }

    public function falsy(): bool
    {
        return true === (new Operation\Falsy())()($this->execute())->current();
    }

    public function filter(callable ...$callbacks): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Filter())()(...$callbacks)], $this->source);
    }

    /**
     * @template V
     *
     * @param V $default
     * @param (callable(T, TKey, iterable<TKey, T>): bool) ...$callbacks
     *
     * @return T|V
     */
    public function find(mixed $default = null, callable ...$callbacks)
    {
        /** @var T|V $found */
        $found = (new Operation\Find())()($default)(...$callbacks)($this->execute())->current();

        return $found;
    }

    /**
     * @template V
     *
     * @param V $default
     *
     * @return T|V
     */
    public function first(mixed $default = null)
    {
        /** @var T|V $value */
        $value = self::firstOrDefault((new Operation\First())()($this->execute()), $default);

        return $value;
    }

    public function flatMap(callable $callback): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\FlatMap())()($callback)], $this->source);
    }

    public function flatten(int $depth = PHP_INT_MAX): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Flatten())()($depth)], $this->source);
    }

    public function flip(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Flip())()], $this->source);
    }

    /**
     * @template V
     *
     * @param callable(V, T, TKey, iterable<TKey, T>): V $callback
     * @param V $initial
     *
     * @return V
     */
    public function foldLeft(callable $callback, mixed $initial)
    {
        /** @var V $folded */
        $folded = self::firstOrDefault((new Operation\FoldLeft())()($callback)($initial)($this->execute()));

        return $folded;
    }

    /**
     * @template V
     *
     * @param callable((T|V), T, TKey, iterable<TKey, T>): V $callback
     *
     * @return V
     */
    public function foldLeft1(callable $callback): mixed
    {
        /** @var V $folded */
        $folded = self::firstOrDefault((new Operation\FoldLeft1())()($callback)($this->execute()));

        return $folded;
    }

    /**
     * @template V
     *
     * @param callable(V, T, TKey, iterable<TKey, T>): V $callback
     * @param V $initial
     *
     * @return V
     */
    public function foldRight(callable $callback, mixed $initial): mixed
    {
        /** @var V $folded */
        $folded = self::firstOrDefault((new Operation\FoldRight())()($callback)($initial)($this->execute()));

        return $folded;
    }

    /**
     * @template V
     *
     * @param callable((T|V), T, TKey, iterable<TKey, T>): V $callback
     *
     * @return V
     */
    public function foldRight1(callable $callback): mixed
    {
        /** @var V $folded */
        $folded = self::firstOrDefault((new Operation\FoldRight1())()($callback)($this->execute()));

        return $folded;
    }

    public function forget(mixed ...$keys): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Forget())()($keys)], $this->source);
    }

    public function frequency(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Frequency())()], $this->source);
    }

    /**
     * @template NewTKey
     * @template NewT
     *
     * @param callable(mixed ...$parameters): iterable<NewTKey, NewT> $callable
     * @param iterable<int, mixed> $parameters
     *
     * @return CollectionInterface<NewTKey, NewT>&self<NewTKey, NewT>
     */
    public static function fromCallable(callable $callable, iterable $parameters = []): CollectionInterface
    {
        /** @var self<NewTKey, NewT> $collection */
        $collection = new self([], static fn (): iterable => $callable(...$parameters));

        return $collection;
    }

    /**
     * @param Closure(resource): mixed $consumer
     *
     * @return CollectionInterface<int, string|mixed>&self<int, string|mixed>
     */
    public static function fromFile(string $filepath, ?Closure $consumer = null): CollectionInterface
    {
        /** @var self<int, mixed|string> $collection */
        $collection = new self(
            [],
            static fn (): Generator => (new ResourceIteratorAggregate(fopen($filepath, 'rb'), true, $consumer))->getIterator(),
        );

        return $collection;
    }

    /**
     * @template NewTKey
     * @template NewT
     *
     * @param Generator<NewTKey, NewT> $generator
     *
     * @return CollectionInterface<NewTKey, NewT>&self<NewTKey, NewT>
     */
    public static function fromGenerator(Generator $generator): CollectionInterface
    {
        /** @var self<NewTKey, NewT> $collection */
        $collection = new self([], new NoRewindIterator($generator));

        return $collection;
    }

    /**
     * @template UKey
     * @template U
     *
     * @param iterable<UKey, U> $iterable
     *
     * @return CollectionInterface<UKey, U>&self<UKey, U>
     */
    public static function fromIterable(iterable $iterable): CollectionInterface
    {
        /** @var self<UKey, U> $collection */
        $collection = new self([], $iterable instanceof Generator ? new NoRewindIterator($iterable) : $iterable);

        return $collection;
    }

    /**
     * @param resource $resource
     *
     * @return CollectionInterface<int, string>&self<int, string>
     */
    public static function fromResource($resource): CollectionInterface
    {
        /** @var self<int, string> $collection */
        $collection = new self([], static fn (): Generator => (new ResourceIteratorAggregate($resource))->getIterator());

        return $collection;
    }

    /**
     * @return CollectionInterface<int, string>&self<int, string>
     */
    public static function fromString(string $string, string $delimiter = ''): CollectionInterface
    {
        /** @var self<int, string> $collection */
        $collection = new self([], static fn (): Generator => (new StringIteratorAggregate($string, $delimiter))->getIterator());

        return $collection;
    }

    /**
     * @template V
     *
     * @param TKey $key
     * @param V $default
     *
     * @return T|V
     */
    public function get(mixed $key, mixed $default = null)
    {
        /** @var T|V $value */
        $value = self::firstOrDefault((new Operation\Get())()($key)($default)($this->execute()), $default);

        return $value;
    }

    /**
     * @return Traversable<TKey, T>
     */
    public function getIterator(): Traversable
    {
        $iterable = $this->execute();

        if ($iterable instanceof Traversable) {
            return $iterable;
        }

        /** @var Traversable<TKey, T> $iterator */
        $iterator = new ArrayIterator($iterable);

        return $iterator;
    }

    public function group(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Group())()], $this->source);
    }

    public function groupBy(callable $callback): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\GroupBy())()($callback)], $this->source);
    }

    public function has(callable ...$callbacks): bool
    {
        return true === (new Operation\Has())()(...$callbacks)($this->execute())->current();
    }

    /**
     * @template V
     *
     * @param V $default
     *
     * @return T|V
     */
    public function head(mixed $default = null)
    {
        /** @var T|V $value */
        $value = self::firstOrDefault((new Operation\Head())()($this->execute()), $default);

        return $value;
    }

    public function ifThenElse(callable $condition, callable $then, ?callable $else = null): CollectionInterface
    {
        $identity =
            /**
             * @param T $value
             *
             * @return T
             */
            static fn (mixed $value): mixed => $value;

        return new self([...$this->pipe, (new Operation\IfThenElse())()($condition)($then)($else ?? $identity)], $this->source);
    }

    public function implode(string $glue = ''): string
    {
        return self::firstOrDefault((new Operation\Implode())()($glue)($this->execute()), '');
    }

    public function init(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Init())()], $this->source);
    }

    public function inits(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Inits())()], $this->source);
    }

    public function interleave(iterable ...$iterables): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Interleave())()(...$iterables)], $this->source);
    }

    public function intersect(mixed ...$values): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Intersect())()($values)], $this->source);
    }

    public function intersectKeys(mixed ...$keys): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\IntersectKeys())()($keys)], $this->source);
    }

    public function intersperse(mixed $element, int $every = 1, int $startAt = 0): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Intersperse())()($element)($every)($startAt)], $this->source);
    }

    public function isEmpty(): bool
    {
        return true === (new Operation\IsEmpty())()($this->execute())->current();
    }

    public function isNotEmpty(): bool
    {
        return true === (new Operation\IsNotEmpty())()($this->execute())->current();
    }

    /**
     * @return array<mixed>
     */
    public function jsonSerialize(): array
    {
        $iterable = $this->execute();

        if (is_array($iterable)) {
            return $iterable;
        }

        return iterator_to_array($iterable, true);
    }

    public function key(int $index = 0)
    {
        /** @var TKey|null $key */
        $key = (new Operation\Key())()($index)($this->execute())->current();

        return $key;
    }

    public function keys(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Keys())()], $this->source);
    }

    /**
     * @template V
     *
     * @param V $default
     *
     * @return T|V
     */
    public function last(mixed $default = null)
    {
        /** @var T|V $value */
        $value = self::firstOrDefault((new Operation\Last())()($this->execute()), $default);

        return $value;
    }

    public function limit(int $count = -1, int $offset = 0): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Limit())()($count)($offset)], $this->source);
    }

    public function lines(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Lines())()], $this->source);
    }

    public function map(callable $callback): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Map())()($callback)], $this->source);
    }

    public function mapN(callable ...$callbacks): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\MapN())()(...$callbacks)], $this->source);
    }

    public function match(callable $callback, ?callable $matcher = null): bool
    {
        return true === (new Operation\MatchOne())()($matcher ?? static fn (): bool => true)($callback)($this->execute())->current();
    }

    public function matching(Criteria $criteria): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Matching())()($criteria)], $this->source);
    }

    /**
     * @template V
     *
     * @param V $default
     *
     * @return T|V
     */
    public function max(mixed $default = null)
    {
        /** @var T|V $value */
        $value = self::firstOrDefault((new Operation\Max())()($this->execute()), $default);

        return $value;
    }

    public function merge(iterable ...$sources): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Merge())()(...$sources)], $this->source);
    }

    /**
     * @template V
     *
     * @param V $default
     *
     * @return T|V
     */
    public function min(mixed $default = null)
    {
        /** @var T|V $value */
        $value = self::firstOrDefault((new Operation\Min())()($this->execute()), $default);

        return $value;
    }

    public function normalize(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Normalize())()], $this->source);
    }

    public function nth(int $step, int $offset = 0): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Nth())()($step)($offset)], $this->source);
    }

    public function nullsy(): bool
    {
        return true === (new Operation\Nullsy())()($this->execute())->current();
    }

    public function pack(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Pack())()], $this->source);
    }

    public function pad(int $size, mixed $value): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Pad())()($size)($value)], $this->source);
    }

    public function pair(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Pair())()], $this->source);
    }

    public function partition(callable ...$callbacks): CollectionInterface
    {
        $map =
            /**
             * @param iterable<TKey, T> $iterable
             *
             * @return Collection<TKey, T>
             */
            static fn (iterable $iterable): Collection => Collection::fromIterable($iterable);

        return new self(
            [...$this->pipe, (new Operation\Partition())()(...$callbacks), (new Operation\Map())()($map)],
            $this->source
        );
    }

    public function permutate(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Permutate())()], $this->source);
    }

    public function pipe(callable ...$callbacks): CollectionInterface
    {
        return new self([...$this->pipe, ...array_values($callbacks)], $this->source);
    }

    public function pluck(mixed $pluck, mixed $default = null): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Pluck())()($pluck)($default)], $this->source);
    }

    public function prepend(mixed ...$items): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Prepend())()($items)], $this->source);
    }

    public function product(iterable ...$iterables): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Product())()(...$iterables)], $this->source);
    }

    public function random(int $size = 1, ?int $seed = null): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Random())()($seed ?? random_int(0, 1000))($size)], $this->source);
    }

    /**
     * @return self<int, float>
     */
    public static function range(float $start = 0.0, float $end = INF, float $step = 1.0): CollectionInterface
    {
        /** @var self<int, float> $collection */
        $collection = new self([], (new Operation\Range())()($start)($end)($step));

        return $collection;
    }

    /**
     * @template V
     *
     * @param callable(V, T, TKey, iterable<TKey, T>): V $callback
     * @param V $initial
     *
     * @return V
     */
    public function reduce(callable $callback, mixed $initial = null)
    {
        /** @var V $reduced */
        $reduced = self::firstOrDefault((new Operation\Reduce())()($callback)($initial)($this->execute()));

        return $reduced;
    }

    public function reduction(callable $callback, mixed $initial = null): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Reduction())()($callback)($initial)], $this->source);
    }

    public function reject(callable ...$callbacks): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Reject())()(...$callbacks)], $this->source);
    }

    /**
     * @template U
     *
     * @param U $value
     *
     * @return self<int, U>
     */
    public static function repeat(mixed $value, int $times = -1): CollectionInterface
    {
        /** @var self<int, U> $collection */
        $collection = new self([], (new Operation\Repeat())()($value)($times));

        return $collection;
    }

    public function reverse(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Reverse())()], $this->source);
    }

    public function rsample(float $probability): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\RSample())()($probability)], $this->source);
    }

    public function same(iterable $other, ?callable $comparatorCallback = null): bool
    {
        $comparatorCallback ??=
            /**
             * @param T $leftValue
             * @param TKey $leftKey
             *
             * @return Closure(T, TKey): bool
             */
            static fn (mixed $leftValue, mixed $leftKey): Closure =>
                /**
                 * @param T $rightValue
                 * @param TKey $rightKey
                 */
                static fn (mixed $rightValue, mixed $rightKey): bool => $leftValue === $rightValue && $leftKey === $rightKey;

        return true === (new Operation\Same())()($other)($comparatorCallback)($this->execute())->current();
    }

    public function scale(
        float $lowerBound,
        float $upperBound,
        float $wantedLowerBound = 0.0,
        float $wantedUpperBound = 1.0,
        float $base = 0.0
    ): CollectionInterface {
        return new self(
            [...$this->pipe, (new Operation\Scale())()($lowerBound)($upperBound)($wantedLowerBound)($wantedUpperBound)($base)],
            $this->source
        );
    }

    public function scanLeft(callable $callback, mixed $initial): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\ScanLeft())()($callback)($initial)], $this->source);
    }

    public function scanLeft1(callable $callback): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\ScanLeft1())()($callback)], $this->source);
    }

    public function scanRight(callable $callback, mixed $initial): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\ScanRight())()($callback)($initial)], $this->source);
    }

    public function scanRight1(callable $callback): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\ScanRight1())()($callback)], $this->source);
    }

    public function shuffle(?int $seed = null): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Shuffle())()($seed ?? random_int(0, 1000))], $this->source);
    }

    public function since(callable ...$callbacks): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Since())()(...$callbacks)], $this->source);
    }

    public function slice(int $offset, int $length = -1): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Slice())()($offset)($length)], $this->source);
    }

    public function sliding(int $size, int $step = 1): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Sliding())()($size)($step)], $this->source);
    }

    public function sort(int $type = OperationInterface\Sortable::BY_VALUES, callable|Closure|null $callback = null): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Sort())()($type)($callback)], $this->source);
    }

    public function span(callable ...$callbacks): CollectionInterface
    {
        $map =
            /**
             * @param iterable<TKey, T> $iterable
             *
             * @return Collection<TKey, T>
             */
            static fn (iterable $iterable): Collection => Collection::fromIterable($iterable);

        return new self(
            [...$this->pipe, (new Operation\Span())()(...$callbacks), (new Operation\Map())()($map)],
            $this->source
        );
    }

    public function split(int $type = OperationInterface\Splitable::BEFORE, callable ...$callbacks): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Split())()($type)(...$callbacks)], $this->source);
    }

    public function squash(): CollectionInterface
    {
        /** @phpstan-ignore return.type */
        return self::fromIterable($this->pack()->all(false))->unpack();
    }

    public function strict(?callable $callback = null): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Strict())()($callback)], $this->source);
    }

    public function tail(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Tail())()], $this->source);
    }

    public function tails(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Tails())()], $this->source);
    }

    public function takeWhile(callable ...$callbacks): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\TakeWhile())()(...$callbacks)], $this->source);
    }

    public function tap(callable ...$callbacks): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Tap())()(...$callbacks)], $this->source);
    }

    /**
     * @template U
     *
     * @param callable(int): U $callback
     *
     * @return self<int, U>
     */
    public static function times(int $number = 0, ?callable $callback = null): CollectionInterface
    {
        /** @var self<int, U> $collection */
        $collection = new self([], (new Operation\Times())()($number)($callback));

        return $collection;
    }

    public function transpose(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Transpose())()], $this->source);
    }

    public function truthy(): bool
    {
        return true === (new Operation\Truthy())()($this->execute())->current();
    }

    /**
     * @template U
     *
     * @param callable(U...): iterable<array-key, U> $callback
     * @param iterable<array-key, U> $parameters
     *
     * @return CollectionInterface<int, iterable<array-key, U>>
     */
    public static function unfold(callable $callback, iterable $parameters = []): CollectionInterface
    {
        /** @var CollectionInterface<int, iterable<array-key, U>> $collection */
        $collection = new self([], (new Operation\Unfold())()($parameters)($callback));

        return $collection;
    }

    public function unlines(): string
    {
        return self::firstOrDefault((new Operation\Unlines())()($this->execute()), '');
    }

    public function unpack(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Unpack())()], $this->source);
    }

    public function unpair(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Unpair())()], $this->source);
    }

    public function until(callable ...$callbacks): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Until())()(...$callbacks)], $this->source);
    }

    public function unwindow(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Unwindow())()], $this->source);
    }

    public function unwords(): string
    {
        return self::firstOrDefault((new Operation\Unwords())()($this->execute()), '');
    }

    public function unwrap(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Unwrap())()], $this->source);
    }

    public function unzip(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Unzip())()], $this->source);
    }

    public function when(callable $predicate, callable $whenTrue, ?callable $whenFalse = null): CollectionInterface
    {
        $whenFalse ??=
            /**
             * @param iterable<TKey, T> $iterable
             *
             * @return iterable<TKey, T>
             */
            static fn (iterable $iterable): iterable => $iterable;

        return new self([(new Operation\When())()($predicate)($whenTrue)($whenFalse)], $this);
    }

    public function window(int $size): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Window())()($size)], $this->source);
    }

    public function words(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Words())()], $this->source);
    }

    public function wrap(): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Wrap())()], $this->source);
    }

    public function zip(iterable ...$iterables): CollectionInterface
    {
        return new self([...$this->pipe, (new Operation\Zip())()(...$iterables)], $this->source);
    }

    /**
     * @return iterable<mixed, mixed>
     */
    private function execute(): iterable
    {
        $iterable = $this->source instanceof Closure ? ($this->source)() : $this->source;

        foreach ($this->pipe as $operation) {
            /** @var iterable<mixed, mixed> $iterable */
            $iterable = $operation($iterable);
        }

        return $iterable;
    }

    /**
     * @template U
     * @template V
     *
     * @param iterable<mixed, U> $iterable
     * @param V $default
     *
     * @return U|V
     */
    private static function firstOrDefault(iterable $iterable, mixed $default = null): mixed
    {
        foreach ($iterable as $value) {
            return $value;
        }

        return $default;
    }
}
