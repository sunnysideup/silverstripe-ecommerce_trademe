# Upgrade to Silverstripe CMS 6

## Requirements

- ⚠️ BREAKING CHANGE: `silverstripe/recipe-cms` is now `^6.0` (SS4/SS5 no longer supported).
- ⚠️ BREAKING CHANGE: `sunnysideup/ecommerce` is now `dev-main` (was `5.x-dev`).
- **🚨 CRITICAL REVIEW REQUIRED: `dev-main` is an unstable constraint. Confirm that this branch is SS6 compatible and pin to a tagged release once available.**
- `composer.json` `extra` is now `{}` instead of `[]` (valid JSON object).

## BuildTasks (dev tasks)

Applies to `CreateTradeMeCsvTask`, `ExportToTradeMeTask`, `ResetTradeMeTask`, `ResetTradeMeTaskHard`.

- ⚠️ BREAKING CHANGE: Replace `run($request)` with `protected function execute(InputInterface $input, PolyOutput $output): int`. Return `Command::SUCCESS`. Update any subclasses or code calling `run()`.
- ⚠️ BREAKING CHANGE: Type the properties: `protected string $title`, `protected bool $enabled`, and make `$description` `protected static string`. Subclasses must match.
- ⚠️ BREAKING CHANGE: `CreateTradeMeCsvTask` no longer reads `$_GET['details']`. Use the `--details` CLI option (declared in `getOptions()`) instead of `?details=1`.
- **🚨 CRITICAL REVIEW REQUIRED: `CreateTradeMeCsvTask` still outputs HTML via its own `output()` method and still tells users to "Add ?details=1 to your URL". Update this message and the "NEXT" link (`/dev/tasks/ExportToTradeMeTask/`) to match the SS6 task runner, and check that output reaches `PolyOutput`.**
- **🚨 CRITICAL REVIEW REQUIRED: `ResetTradeMeTask` SQL uses an invalid operator (`ShowOnTradeMe !== 'always'`). Change to `<>` before enabling the task (it is currently disabled).**

## Extensions

- ⚠️ BREAKING CHANGE: `EcommerceConfigTradeMeExtension` and `ProductGroupTradeMeExtension` now extend `SilverStripe\Core\Extension` instead of `SilverStripe\ORM\DataExtension`.
- **🚨 CRITICAL REVIEW REQUIRED: These extensions declare `$db` fields and `updateCMSFields`. Run `dev/build` and verify the `TradeMeIntro` and `TradeMeCategoryID` columns are still created and that the CMS fields still appear. Revert to `DataExtension` if not.**
- Replace `$this->owner` with `$this->getOwner()` in all extensions (the public `$owner` property is removed in SS6). Do the same in your own extensions or subclasses.

## Namespace / class changes

- ⚠️ BREAKING CHANGE: `TradeMeCategories` now extends `SilverStripe\Model\ModelData` (was `ViewableData`).
- Update imports in your own code:
  - `SilverStripe\ORM\ArrayList` → `SilverStripe\Model\List\ArrayList`
  - `SilverStripe\ORM\PaginatedList` → `SilverStripe\Model\List\PaginatedList`
  - `SilverStripe\View\ArrayData` → `SilverStripe\Model\Data\ArrayData`

## Config

- ⚠️ BREAKING CHANGE: In `_config/database.legacy.yml`, `classname_value_remapping` now targets `SilverStripe\Dev\Command\DbBuild` (was `SilverStripe\ORM\DatabaseAdmin`). Move any of your own remapping config to the new class.

## Outstanding issues

- **🚨 CRITICAL REVIEW REQUIRED: `src/Control/TradeMeAssignProductController.php` uses `$productGroup` without declaring it. Dynamic properties are deprecated in PHP 8.2+. Declare the property.**
- **🚨 CRITICAL REVIEW REQUIRED: `src/Extensions/ProductTradeMeExtension.php.orig` is a stray backup file. Delete it.**
- **🚨 CRITICAL REVIEW REQUIRED: This upgrade has not been run against an SS6 install. Run `dev/build` and smoke test the CSV task, the FTP export and the assign group/product controllers and templates.**

## Housekeeping

- `.agents/` added to `.gitignore`.
