set shell := ["bash", "-euo", "pipefail", "-c"]

# List available recipes
default:
    @{{just_executable()}} --list --unsorted

# ==============================================================================
# Shortcuts & QA
# ==============================================================================

alias ci := check
alias fmt := fix
alias cs := code-style
alias cs-fix := code-style-fix
alias test := tests
alias phpunit := test-phpunit
alias coverage := test-phpunit-coverage
alias sa := test-static-analysis
alias phpstan := test-phpstan
alias psalm := test-psalm
alias test-mutation := tests-mutation
alias mutation := tests-mutation
alias infection := tests-mutation

# Run all fast CI checks (code style, formatting, static analysis, unit tests)
[group('qa')]
check: code-style oxfmt test-static-analysis test-phpunit

# Autofix all formatting (PHP-CS-Fixer and Oxfmt)
[group('qa')]
fix: code-style-fix oxfmt-fix

# ==============================================================================
# Code style & formatting
# ==============================================================================

# Check PHP code style with PHP-CS-Fixer
[group('style')]
code-style *args='':
    vendor/bin/php-cs-fixer fix --allow-risky=yes --config=.php-cs-fixer.dist.php --dry-run --diff {{args}}

# Fix PHP code style with PHP-CS-Fixer
[group('style')]
code-style-fix *args='':
    vendor/bin/php-cs-fixer fix --allow-risky=yes --config=.php-cs-fixer.dist.php {{args}}

# Check non-PHP files formatting with Oxfmt
[group('style')]
oxfmt *args='':
    nix run nixpkgs#oxfmt -- --check . {{args}}

# Format non-PHP files with Oxfmt
[group('style')]
oxfmt-fix *args='':
    nix run nixpkgs#oxfmt -- --write . {{args}}

# ==============================================================================
# Tests & static analysis
# ==============================================================================

# Run unit tests and static analysis
[group('tests')]
tests: test-phpunit test-static-analysis

# Run all tests including mutation testing
[group('tests')]
tests-all: test-phpunit test-static-analysis tests-mutation

# Run PHPUnit unit tests (without coverage)
[group('tests')]
test-phpunit *args='':
    vendor/bin/phpunit --no-coverage {{args}}

# Run PHPUnit unit tests with code coverage
[group('tests')]
test-phpunit-coverage *args='':
    vendor/bin/phpunit {{args}}

# Run all static analysis tools (PHPStan and Psalm)
[group('tests')]
test-static-analysis: test-phpstan test-psalm

# Run PHPStan static analysis (level 8)
[group('tests')]
test-phpstan *args='':
    vendor/bin/phpstan analyse --level=8 --no-progress src tests/static-analysis {{args}}

# Run Psalm static analysis
[group('tests')]
test-psalm *args='':
    vendor/bin/psalm --no-progress {{args}}

# Run Infection mutation testing
[group('tests')]
tests-mutation *args='':
    vendor/bin/infection run -j 2 {{args}}

# ==============================================================================
# Documentation
# ==============================================================================

# Build HTML documentation via Nix + Sphinx
[group('docs')]
docs-html:
    nix run github:loophp/nix-sphinx#build -- -M html docs/ build/docs

# Build PDF documentation via Nix + Sphinx
[group('docs')]
docs-pdf:
    nix run github:loophp/nix-sphinx#build -- -M latexpdf docs/ build/docs

# Serve documentation locally with live reload
[group('docs')]
docs-serve:
    sphinx-autobuild ./docs ./build/docs

# ==============================================================================
# Composer & maintenance
# ==============================================================================

# Install Composer dependencies
[group('maintenance')]
install *args='':
    composer install {{args}}

# Update Composer dependencies
[group('maintenance')]
update *args='':
    composer update {{args}}

# Validate composer.json
[group('maintenance')]
composer-validate:
    composer validate --no-check-publish --strict

# Clean build artifacts and tool caches
[group('maintenance')]
clean:
    rm -rf build/ .phpunit.cache/ .php-cs-fixer.cache

# ==============================================================================
# Benchmarks
# ==============================================================================

# List available benchmark scenarios
[group('benchmarks')]
bench-list:
    @php -d pcov.enabled=0 benchmarks/bench.php src list

# Run hyperfine benchmarks across comma-separated git refs (use "current" for the working tree)
[group('benchmarks')]
bench refs="origin/master,current" scenario="" iterations="5" runs="5":
    #!/usr/bin/env bash
    set -euo pipefail

    root_dir="$PWD"
    tmp_dir="$(mktemp -d)"
    worktree_dir="$tmp_dir/worktree"
    src_link="$tmp_dir/src"

    cleanup() {
        rm -f "$src_link"
        if [[ -d "$worktree_dir" ]]; then
            git worktree remove --force "$worktree_dir" 2>/dev/null || true
        fi
        rm -rf "$tmp_dir"
    }
    trap cleanup EXIT

    if [[ -n "{{scenario}}" ]]; then
        scenarios=("{{scenario}}")
    else
        mapfile -t scenarios < <(php -d pcov.enabled=0 benchmarks/bench.php src list)
    fi

    echo "Benchmarking refs [{{refs}}] (PHP $(php -r 'echo PHP_VERSION;'), iterations={{iterations}}, runs={{runs}})"
    echo

    setup_cmd="if [ '{ref}' = 'current' ]; then ln -sfn '$root_dir/src' '$src_link'; else git worktree add --detach '$worktree_dir' '{ref}' && ln -sfn '$worktree_dir/src' '$src_link'; fi"
    cleanup_cmd="rm -f '$src_link'; if [ '{ref}' != 'current' ]; then git worktree remove --force '$worktree_dir'; fi"

    for s in "${scenarios[@]}"; do
        echo "=== Scenario: $s ==="
        hyperfine \
            --warmup 2 \
            --runs {{runs}} \
            --parameter-list ref "{{refs}}" \
            --setup "$setup_cmd" \
            --cleanup "$cleanup_cmd" \
            --command-name "{ref}" \
            "php -d pcov.enabled=0 benchmarks/bench.php '$src_link' '$s' '{{iterations}}'"
        echo
    done

# Run the combined benchmark suite across all scenarios at once
[group('benchmarks')]
bench-all refs="origin/master,current" iterations="10" runs="5":
    @{{just_executable()}} bench "{{refs}}" all "{{iterations}}" "{{runs}}"

# Benchmark the PHPUnit test suite across comma-separated git refs (use "current" for the working tree)
[group('benchmarks')]
bench-tests refs="origin/master,current" runs="10":
    #!/usr/bin/env bash
    set -euo pipefail

    root_dir="$PWD"
    tmp_dir="$(mktemp -d)"
    worktree_dir="$tmp_dir/worktree"
    target_link="$tmp_dir/target"

    cleanup() {
        rm -f "$target_link"
        if [[ -d "$worktree_dir" ]]; then
            git worktree remove --force "$worktree_dir" 2>/dev/null || true
        fi
        rm -rf "$tmp_dir"
    }
    trap cleanup EXIT

    echo "Benchmarking PHPUnit across refs [{{refs}}] (PHP $(php -r 'echo PHP_VERSION;'), runs={{runs}})"
    echo

    setup_cmd="if [ '{ref}' = 'current' ]; then ln -sfn '$root_dir' '$target_link'; else git worktree add --detach '$worktree_dir' '{ref}' && composer install --working-dir='$worktree_dir' --no-interaction --no-progress --quiet && ln -sfn '$worktree_dir' '$target_link'; fi"
    cleanup_cmd="rm -f '$target_link'; if [ '{ref}' != 'current' ]; then git worktree remove --force '$worktree_dir'; fi"

    hyperfine \
        --warmup 2 \
        --runs {{runs}} \
        --parameter-list ref "{{refs}}" \
        --setup "$setup_cmd" \
        --cleanup "$cleanup_cmd" \
        --command-name "{ref}" \
        "php -d pcov.enabled=0 '$target_link/vendor/bin/phpunit' --configuration '$target_link/phpunit.xml' --order-by=default --no-coverage --no-logging --do-not-cache-result"
