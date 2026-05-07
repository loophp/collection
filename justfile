set shell := ["bash", "-euo", "pipefail", "-c"]

# List available recipes
default:
    @just --list

# List available benchmark scenarios
bench-list:
    @php -d pcov.enabled=0 benchmarks/bench.php src list

# Run hyperfine benchmarks across comma-separated git refs (use "current" for the working tree)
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
bench-all refs="origin/master,current" iterations="10" runs="5":
    @just bench "{{refs}}" all "{{iterations}}" "{{runs}}"

# Benchmark the PHPUnit test suite across comma-separated git refs (use "current" for the working tree)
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
