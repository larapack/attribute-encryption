# Changelog

All notable changes to `larapack/attribute-encryption` are documented in this file.

## [1.1.0] - Unreleased

### Added
- Support for Laravel 6 – 8 and PHP 7.2 – 8.0.
- A step-by-step guide for moving to Laravel's built-in `encrypted` cast (Laravel 8+).
- Test suite and GitHub Actions CI for Laravel 6, 7 and 8.
- README badges, compatibility table, CHANGELOG and CONTRIBUTING guide.

### Fixed
- `null` values are no longer encrypted, and reading a `null` column no longer throws a `DecryptException`.
- The `Manipulateable` check now also finds the trait when a parent model uses it.
- The error message named the wrong trait (`Hashable`).
- Uses the `Crypt` facade class directly instead of relying on the `Crypt` alias.

### Changed
- Requires `larapack/attribute-manipulation` ^1.1.
- The class now lives in `src/Encryptable.php` with a standard PSR-4 autoloader. The namespace is unchanged.

## [1.0.0] - 2016-03-04

- Initial release.
