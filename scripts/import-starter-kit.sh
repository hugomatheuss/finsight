#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")/.."
project_dir=$(pwd -P)
revision=12c8185609b10802b96d740dc5c4fcac0d66ade3
upstream=https://github.com/laravel/vue-starter-kit.git

mkdir -p tmp
stage=$(mktemp -d "$project_dir/tmp/starter-kit.XXXXXXXX")
trap 'rm -rf -- "$stage"' EXIT

git init --quiet --template= "$stage/repo"
GIT_TERMINAL_PROMPT=0 git -C "$stage/repo" -c credential.helper= fetch --no-tags --depth=1 "$upstream" "$revision"
test "$(git -C "$stage/repo" rev-parse FETCH_HEAD)" = "$revision"

mkdir "$stage/source"
git -C "$stage/repo" archive "$revision" | tar -x -C "$stage/source"
git -C "$stage/repo" ls-tree -r --name-only -z "$revision" > "$stage/files"
files=()

while IFS= read -r -d '' file; do
    case "$file" in
        .env|.env.*|.gitignore|.github/*|.nvmrc|.php-version|AGENTS.md|README.md|docs/*|phpunit.xml|routes/web.php|resources/js/pages/Dashboard.vue|tests/TestCase.php)
            continue
            ;;
    esac

    [[ -f "$stage/source/$file" && ! -L "$stage/source/$file" ]] || continue
    target="$project_dir/$file"
    if [[ -L "$target" || "$(realpath -m -- "$target")" != "$target" ]]; then
        printf 'Caminho incompatível com a importação: %s\n' "$file" >&2
        exit 1
    fi

    if [[ -e "$target" ]] && ! cmp -s -- "$stage/source/$file" "$target"; then
        printf 'Arquivo local diferente do starter kit: %s\n' "$file" >&2
        exit 1
    fi

    files+=("$file")
done < "$stage/files"

for file in "${files[@]}"; do
    target="$project_dir/$file"
    mkdir -p -- "$(dirname "$target")"
    if [[ ! -e "$target" ]]; then
        cp -p -- "$stage/source/$file" "$target"
    fi
done

printf 'Starter kit oficial importado na revisão %s.\n' "$revision"
