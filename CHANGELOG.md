# Release Notes for Craft Flare

## 1.3.5 - 2026-12-10
### Changed
- `spatie/flare-client-php` is now required as `^1.8` instead of exactly `1.8.0`, so sites get Flare client fixes and can require the client themselves.
- Added `fields` and `loginName` to the default `censorRequestBodyFields`. Craft's entry forms, guest entries, and Formie post custom fields under `fields[...]`, and Craft's login form posts `loginName`, so form submissions no longer send names, email addresses, and messages to Flare. Projects that set `censorRequestBodyFields` in `config/craft-flare.php` or saved it on the settings page keep their own list and should add both.

### Added
- The README explains that a configured `censorRequestBodyFields` list replaces the default, and how to extend it.

## 1.3.4 - 2026-06-21
### Added
- Added the `ignoredHttpStatusCodes` setting (defaults to `[403, 404]`) to configure which HTTP status codes are filtered out before reporting.

### Changed
- HTTP exceptions are now filtered by status code instead of exception class, so generic `HttpException(403|404)` throws from third-party code (e.g. verbb/wishlist) are filtered too, not just `ForbiddenHttpException` / `NotFoundHttpException`.

## 1.3.3 - 2025-11-18
### Fixed
- Ensures error code is an integer.

## 1.3.2 - 2025-04-07
### Added
- Added queue handling exceptions.

## 1.3.1 - 2025-03-11
### Changed
- Improved reporting of fatal PHP errors.

## 1.3.0 - 2025-03-11
### Added
- Now also reporting fatal PHP errors.

## 1.2.1 - 2025-02-07
### Changed
- Now also filtering out `ForbiddenHttpException` and `{% exit 403 %}` Twig statements.

## 1.2.0 - 2025-01-29
### Added
- Ability to test error reporting via dedicated buttons on the settings page.

### Changed
- No longer reporting `{% exit 404 %}` Twig statements, aligning with the existing filtering of `NotFoundHttpException`.

## 1.1.1 - 2024-12-16
### Fixed
- Fixed exception when Flare key was not provided

## 1.1.0 - 2024-11-20
### Added
- Ability to enable censoring queries

## 1.0.6 - 2024-11-08
### Added
- Ability to access the Flare instance via `CraftFlare::getFlareInstance()`

## 1.0.5 - 2024-11-07
### Fixed
- IP addresses in the request header were not correctly censored

## 1.0.4 - 2024-11-07
### Changed
- Refactoring to use a FlareService and gather system data after the Craft app is initialized 

## 1.0.3 - 2024-10-24
### Fixed
- Catching non-initialized Flare instance 

## 1.0.2 - 2024-10-24
### Added
- Added changelog

## 1.0.1 - 2024-10-24
### Fixed
- Accessing user data before init

## 1.0.0 - 2024-10-18
- Initial release
