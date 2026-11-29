# Final review

## Fixed
- src/Tasks/*.php (4 tasks): migrated `run($request)` to SS6 `execute(InputInterface, PolyOutput): int`, typed `$title`/`$enabled`, static `$description`; `?details=1` is now a `--details` option via `getOptions()` (SS6 BuildTask API).
- src/Extensions/ProductTradeMeExtension.php: replaced `$this->owner` with `$this->getOwner()` (public `$owner` removed in SS6).

## ⚠️ Upgrade work still to do
- src/Control/TradeMeAssignProductController.php: `$productGroup` is used but never declared (dynamic property).
- src/Tasks/ResetTradeMeTask.php: SQL uses invalid `!==` (task is disabled).
- src/Extensions/ProductTradeMeExtension.php.orig: stray backup file, should be deleted.
- composer.json: `sunnysideup/ecommerce` is `dev-main`; confirm it is SS6 compatible.
- Not run against an SS6 install; `dev/build` and the controller/template flow need a smoke test.
