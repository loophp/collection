Contributing
============

Feel free to contribute by sending pull requests. We are usually very
responsive and will help guide your pull request from beginning to end.

The maintainers are always happy to receive feedback and pull requests in this
project. Discussions, bug reports, and feedback are all welcome as long as they
are polite and respectful.

The contribution process is clear and open; everything **must** be done on GitHub.

You are more than welcome to contribute any kind of modification, as long as it
makes sense for the library.

If you prefer, you can start by `creating an issue`_ and discussing what you
want to do in ``loophp/collection``.

Development environment
-----------------------

This library provides a reproducible development environment based on Nix_.

There are many operating systems, Linux distributions, and ways to install
development dependencies. To avoid "works on my machine" issues, you can use
the Nix_ package manager, which runs on Linux and macOS.

After `installing Nix`_, if you are using a non-NixOS operating system, enable
Nix ``nix-command`` and ``flakes`` support as described on the `Nix wiki`_.

Once this is done, you can optionally install `nix-direnv`_ to automatically
load the PHP environment upon entering the project directory, using the
``.envrc`` file at the root of this repository.

If you are not using `nix-direnv`_, you can enter the development shell manually:

.. code-block:: bash

    nix shell github:loophp/nix-shell#env-php85 --impure

Additional tools for changelog generation and documentation builds can also be
loaded via Nix:

.. code-block:: bash

    nix shell github:loophp/nix-auto-changelog
    nix shell github:loophp/nix-sphinx

Sponsoring
----------

If you cannot contribute to the code and are willing to help, sponsoring is a
great way to show gratitude for the hours invested in this package.

Sponsor any of `the contributors`_ through GitHub.

.. _creating an issue: https://github.com/loophp/collection/issues/new/choose
.. _Nix: https://nixos.org/nix/
.. _installing Nix: https://nixos.org/download.html
.. _Nix wiki: https://nixos.wiki/wiki/Flakes
.. _nix-direnv: https://github.com/nix-community/nix-direnv
.. _the contributors: https://github.com/loophp/collection/graphs/contributors
