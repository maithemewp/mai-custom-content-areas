# State
Updated: 2026-12-08 by Claude (Opus 5.5)

## Now

1.11.1 is released (PUC 6.0). `develop` carries the fleet "current and consistent" pass: the fleet exclusion list in `.distignore` and `.gitattributes`, PHPStan at level 5 with a day-one baseline (33 errors), `config.platform.php` pinned to `Requires PHP` 8.1, and `mai-sites.json` gitignored. Composer deps are current (PUC 6.0, deployable-guard 1.2.0).

## Next

- Patch re-release with the new exclusions (fleet plan decision 4B), when Mike approves it.
- `PLAN-descendants-and-performance.md` sits at the repo root, outside `docs/`, so it ships in installed copies. Move it to `docs/plans/` (or archive it) when that work is picked up.

## Blocked / waiting on

Nothing.

## Verify

- `zsh ~/Plugins/.agents/audit.sh mai-custom-content-areas` prints only the plugin name.
- `composer install && composer stan` reports no errors (do it in a throwaway copy, or rerun `composer install --no-dev && composer dump-autoload --no-dev` after).
- `php <deployable-guard v1>/bin/deployable-guard check --root=.` prints OK.
- Smoke on every local Herd site that symlinks this repo: plugin active, homepage 200, no new Mai or PUC lines in `debug.log`.

## Gotchas

- `Mai_Template_Part_ACF_Location` extends ACF's `ACF_Location`, which only exists when ACF is active. PHPStan reads the stub in `tests/stubs/acf-location.php` (listed under `scanFiles`). `tests/` never ships.
- The ACF location class is declared inside a function, so PHPStan can't see its properties; those errors sit in the baseline.
- Paid plugin: pushing an annotated `X.Y.Z` tag creates the GitHub Release through `.github/workflows/release.yml`.
- A dev `composer install` writes dev packages into `vendor/composer/installed.json`. Run `composer install --no-dev && composer dump-autoload --no-dev` before committing vendor.
