# Changelog

All notable changes to this addon are listed here.

## 3.0.0 - Unreleased

Oh Dear now maintains this addon. Jonas Siewertsen built versions 1 and 2 as `jonassiewertsen/statamic-oh-dear`.

### Added

- Support for Statamic 6, Laravel 12 and 13, and PHP 8.3 to 8.5.
- New control panel pages, built with Statamic 6 UI components.
- A button on each page that opens the full report in Oh Dear.
- Clear error messages when Oh Dear cannot be reached, or when the API token or monitor ID is wrong.
- The `OH_DEAR_MONITOR_ID` variable. `OH_DEAR_SITE_ID` still works as a fallback.
- Tests, Pint and PHPStan, run on GitHub Actions.

### Changed

- The package is now `ohdearapp/ohdear-statamic-addon`.
- The PHP namespace is now `OhDear\StatamicAddon`.
- The license is MIT.
- The config file is published to `config/oh-dear.php`, with the `oh-dear-config` tag.
- The addon uses version 4.7 or higher of the Oh Dear PHP SDK.
- Pages for a check that is not enabled now say so, instead of asking Oh Dear for a report.

### Fixed

- Automatic maintenance periods work again. Version 2 extended container bindings that Laravel 9 removed, so `php artisan down` never started a maintenance period.
- An API error no longer breaks every Oh Dear page and the dashboard.
- `php artisan down` and `php artisan up` still work when Oh Dear cannot be reached.

### Removed

- Support for Statamic 3, 4 and 5.
- Laravel Mix and the front-end build. The addon has no front-end assets any more.
