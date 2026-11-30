Tests, code quality and benchmarks
==================================

Workflow
--------

Every time changes are introduced into the library, `GitHub Actions`_
runs the test suite and static analysis checks.

Unit tests
----------

Unit tests are written with `PHPUnit`_ and can be executed locally with:

.. code-block:: bash

    just test-phpunit
    # with coverage:
    just test-phpunit-coverage

`PHPInfection`_ is also used for mutation testing to ensure the code is
thoroughly tested:

.. code-block:: bash

    just tests-mutation

Static analysis
---------------

The library is analyzed with `PHPStan`_ (level 8) and `Psalm`_.
Type-level tests live in ``tests/static-analysis``.

.. code-block:: bash

    just test-static-analysis
    # or individually:
    just test-phpstan
    just test-psalm

Benchmarks
----------

Performance benchmarks are powered by `hyperfine`_ and `just`_ via the project
``justfile``, comparing arbitrary git refs (and ``current`` for the working
tree) using isolated ``git worktree`` checkouts:

.. code-block:: bash

    # List available benchmark recipes and scenarios
    just
    just bench-list

    # Run the combined benchmark suite across git refs
    just bench-all "origin/master,current"

    # Run a specific scenario
    just bench "origin/master,current" pipeline

    # Benchmark the PHPUnit test suite across git refs
    just bench-tests "origin/master,current"

Code style
----------

The PHP code style is based on `PSR-12`_ plus project-specific conventions,
enforced with `PHP-CS-Fixer`_. Non-PHP files are formatted with `Oxfmt`_:

.. code-block:: bash

    just code-style       # or: just cs
    just code-style-fix   # or: just cs-fix
    just oxfmt
    just oxfmt-fix

    # Run all fast QA checks (code style, formatting, static analysis, unit tests):
    just check

Documentation
-------------

The project's documentation is built with `Sphinx`_.

.. code-block:: bash

    just docs-html
    just docs-pdf
    just docs-serve

.. _PSR-12: https://www.php-fig.org/psr/psr-12/
.. _GitHub Actions: https://github.com/loophp/collection/actions
.. _PHPUnit: https://www.phpunit.de/
.. _PHPInfection: https://github.com/infection/infection
.. _PHPStan: https://github.com/phpstan/phpstan
.. _Psalm: https://github.com/vimeo/psalm
.. _PHP-CS-Fixer: https://cs.symfony.com/
.. _hyperfine: https://github.com/sharkdp/hyperfine
.. _just: https://github.com/casey/just
.. _Oxfmt: https://oxc.rs/docs/guide/usage/formatter.html
.. _Sphinx: https://www.sphinx-doc.org/
