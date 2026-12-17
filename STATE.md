# State
Updated: 2026-12-17 by Claude (Opus 5.5)

## Now

1.11.2 is released (GitHub release made by the tag workflow). It fixes a `case` ending in a semicolon in `maicca_is_editor()`, which PHP 8.5 deprecates, and adds `Tested up to: 7.2`. The repo also carries the fleet exclusion list and PHPStan at level 5 with a baseline, neither of which ships to sites. Composer deps are current (PUC 6.0, deployable-guard 1.2.0).

## Next

- `PLAN-descendants-and-performance.md` sits at the repo root, outside `docs/`, so it ships in installed copies. Move it to `docs/plans/` (or archive it) when that work is picked up.

## Blocked / waiting on

Nothing.

## Verify

- `composer install && composer stan` reports no errors (do it in a throwaway copy, or rerun `composer install --no-dev && composer dump-autoload --no-dev` after).
- `php <deployable-guard v1>/bin/deployable-guard check --root=.` prints OK.
- Smoke on every local Herd site that symlinks this repo: plugin active, homepage 200, no new Mai or PUC lines in `debug.log`.

## Gotchas

- `Mai_Template_Part_ACF_Location` extends ACF's `ACF_Location`, which only exists when ACF is active. PHPStan reads the stub in `tests/stubs/acf-location.php` (listed under `scanFiles`). `tests/` never ships.
- The ACF location class is declared inside a function, so PHPStan can't see its properties; those errors sit in the baseline.
- Paid plugin: pushing an annotated `X.Y.Z` tag creates the GitHub Release through `.github/workflows/release.yml`.
- A dev `composer install` writes dev packages into `vendor/composer/installed.json`. Run `composer install --no-dev && composer dump-autoload --no-dev` before committing vendor.
