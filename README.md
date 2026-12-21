# Attribute Encryption

[![Latest Version on Packagist](https://img.shields.io/packagist/v/larapack/attribute-encryption.svg?style=flat-square)](https://packagist.org/packages/larapack/attribute-encryption)
[![Total Downloads](https://img.shields.io/packagist/dt/larapack/attribute-encryption.svg?style=flat-square)](https://packagist.org/packages/larapack/attribute-encryption)
[![PHP Version](https://img.shields.io/packagist/dependency-v/larapack/attribute-encryption/php.svg?style=flat-square)](https://packagist.org/packages/larapack/attribute-encryption)
[![Laravel](https://img.shields.io/badge/laravel-6%20%E2%80%93%208-FF2D20.svg?style=flat-square&logo=laravel&logoColor=white)](#compatibility)
[![Tests](https://img.shields.io/github/actions/workflow/status/larapack/attribute-encryption/tests.yml?branch=master&label=tests&style=flat-square)](https://github.com/larapack/attribute-encryption/actions/workflows/tests.yml)
[![License](https://img.shields.io/packagist/l/larapack/attribute-encryption.svg?style=flat-square)](LICENSE)

Encrypt chosen Eloquent attributes when they're written and decrypt them when they're read, using Laravel's encrypter and your `APP_KEY`.

> [!IMPORTANT]
> **On Laravel 8 or newer? Use the built-in `encrypted` cast instead.** Laravel 8 added [encrypted casting](https://laravel.com/docs/eloquent-mutators#encrypted-casting), which does the same job out of the box. This package supports Laravel 6 – 8 to help older apps and to give you time to [migrate](#migrating-to-the-built-in-encrypted-cast).

## Installation

```bash
composer require larapack/attribute-encryption
```

## Usage

Add the `Manipulateable` and `Encryptable` traits to your model and list the attributes to encrypt:

```php
use Illuminate\Database\Eloquent\Model;
use Larapack\AttributeEncryption\Encryptable;
use Larapack\AttributeManipulation\Manipulateable;

class Account extends Model
{
    use Manipulateable;
    use Encryptable;

    protected $encrypt = ['secret'];
}
```

```php
$account = new Account;
$account->secret = 'hunter2';

$account->secret;                          // "hunter2"
$account->getOriginalAttribute('secret');  // "eyJpdiI6..." (what's stored in the database)
```

- `null` is stored as `null`, not encrypted.
- Use a `text` column: encrypted values are much longer than the original.
- `toArray()` and JSON output contain the **encrypted** value. Add the attribute to `$hidden` if it shouldn't be sent to clients.

## Migrating to the built-in `encrypted` cast

From Laravel 8 you can drop this package. The data needs a one-time conversion, because this package stores values with `Crypt::encrypt()` (serialized), while the `encrypted` cast uses `Crypt::encryptString()` (not serialized).

**1. Re-encrypt the existing values** in a migration. This uses the query builder, so it doesn't go through the model's traits:

```php
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

DB::table('accounts')->whereNotNull('secret')->orderBy('id')->each(function ($row) {
    DB::table('accounts')->where('id', $row->id)->update([
        'secret' => Crypt::encryptString(Crypt::decrypt($row->secret)),
    ]);
});
```

**2. Swap the traits for the cast** on your model:

```diff
 class Account extends Model
 {
-    use Manipulateable;
-    use Encryptable;
-
-    protected $encrypt = ['secret'];
+    protected $casts = [
+        'secret' => 'encrypted',
+    ];
 }
```

**3. Remove the packages:** `composer remove larapack/attribute-encryption larapack/attribute-manipulation`

A few things to know:
- For arrays or objects, use `encrypted:array`, `encrypted:collection` or `encrypted:object`, and store `Crypt::encryptString(json_encode(Crypt::decrypt($row->secret)))` in step 1.
- Unlike this package, the `encrypted` cast includes the **decrypted** value in `toArray()` and JSON. Make sure sensitive attributes are in `$hidden`.
- Deploy steps 1 and 2 together: old code can't read the new format, and new code can't read the old one.

## Compatibility

| larapack/attribute-encryption | Laravel | PHP |
|---|---|---|
| 1.1.x | 6 – 8 | 7.2 – 8.0 |
| 1.0.0 | 5.x | 5.5+ |

For Laravel 9 and newer, use the built-in [`encrypted` cast](#migrating-to-the-built-in-encrypted-cast).

## Testing

```bash
composer test
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for what changed between releases.

## Contributing

Contributions are welcome. See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

The MIT License (MIT). See [LICENSE](LICENSE) for details.
