<?php

declare(strict_types=1);

namespace App;

use Closure;
use loophp\collection\Collection;

include __DIR__ . '/../../../../vendor/autoload.php';

// Example 1 -> Using the default callbacks, with scalar values
// Only consecutive duplicates are removed; non-adjacent values are preserved.
$collection = Collection::fromIterable(['a', 'a', 'b', 'b', 'a', 'c', 'c'])
    ->dedupe(); // [0 => 'a', 2 => 'b', 4 => 'a', 5 => 'c']

// Example 2 -> Using a custom comparator callback, with object values
final class User
{
    public function __construct(private string $name) {}

    public function name(): string
    {
        return $this->name;
    }
}

$users = [
    new User('foo'),
    new User('foo'),
    new User('bar'),
    new User('foo'),
];

$collection = Collection::fromIterable($users)
    ->dedupe(
        static fn (User $left): Closure => static fn (User $right): bool => $left->name() === $right->name()
    ); // [0 => User<foo>, 2 => User<bar>, 3 => User<foo>]

// Example 3 -> Using a custom accessor callback, with object values
final class Person
{
    public function __construct(private string $name) {}

    public function name(): string
    {
        return $this->name;
    }
}

$people = [
    new Person('foo'),
    new Person('foo'),
    new Person('bar'),
    new Person('foo'),
];

$collection = Collection::fromIterable($people)
    ->dedupe(
        null,
        static fn (Person $person): string => $person->name()
    ); // [0 => Person<foo>, 2 => Person<bar>, 3 => Person<foo>]

// Example 4 -> Using both accessor and comparator callbacks, with object values
final class Cat
{
    public function __construct(private string $name) {}

    public function name(): string
    {
        return $this->name;
    }
}

$cats = [
    new Cat('izumi'),
    new Cat('nakano'),
    new Cat('booba'),
    new Cat('booba'),
];

$collection = Collection::fromIterable($cats)
    ->dedupe(
        static fn (string $left): Closure => static fn (string $right): bool => $left === $right,
        static fn (Cat $cat): string => $cat->name()
    ); // [0 => Cat<izumi>, 1 => Cat<nakano>, 2 => Cat<booba>]

// Example 5 -> Works lazily in O(1) memory on infinite collections
$collection = Collection::fromIterable([1, 1, 2, 2])
    ->cycle()
    ->dedupe()
    ->limit(6); // [0 => 1, 2 => 2, 0 => 1, 2 => 2, 0 => 1, 2 => 2]
