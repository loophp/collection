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

    ./vendor/bin/phpunit

`PHPInfection`_ is also used for mutation testing to ensure the code is
thoroughly tested:

.. code-block:: bash

    ./vendor/bin/infection run -j 2

Static analysis
---------------

The library is analyzed with `PHPStan`_ (level 8) and `Psalm`_.
Type-level tests live in ``tests/static-analysis``.

.. code-block:: bash

    ./vendor/bin/phpstan analyse --level=8 src tests/static-analysis
    ./vendor/bin/psalm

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

The PHP code style is based on `PSR-12`_ plus project-specific conventions.
To format non-PHP files across the project with `Prettier`_:

.. code-block:: bash

    nix run nixpkgs#nodePackages.prettier --impure -- --write .

Documentation
-------------

The project's documentation is built with `Sphinx`_.
To run a local documentation server and preview your changes:

.. code-block:: bash

    composer doc-server
    # or:
    sphinx-autobuild ./docs ./build/docs

.. _PSR-12: https://www.php-fig.org/psr/psr-12/
.. _GitHub Actions: https://github.com/loophp/collection/actions
.. _PHPUnit: https://www.phpunit.de/
.. _PHPInfection: https://github.com/infection/infection
.. _PHPStan: https://github.com/phpstan/phpstan
.. _Psalm: https://github.com/vimeo/psalm
.. _Mago: https://mago.carthage.software/
.. _hyperfine: https://github.com/sharkdp/hyperfine
.. _just: https://github.com/casey/just
.. _Prettier: https://prettier.io/
.. _Sphinx: https://www.sphinx-doc.org/
