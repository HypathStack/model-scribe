# Installation

## Requirements

- PHP 8.3 or later
- Laravel 11, 12 or 13

## Install

```bash
composer require hypathbel/model-scribe
```

Publish the configuration and the migration, then migrate:

```bash
php artisan vendor:publish --tag="model-scribe-config"
php artisan vendor:publish --tag="model-scribe-migrations"
php artisan migrate
```

## Upgrading from v1.0.0

```bash
php artisan vendor:publish --tag="model-scribe-migrations"
php artisan migrate
```

The new migration turns `causer_id` and `subject_id` into strings in every
configured table, so UUID and ULID keys work. It can lock large tables while it
runs. If you published the config, add `throw_on_error` to change its default.

Logs written by v1.0.0 may contain `$hidden` attributes such as password hashes.
Upgrading does not remove them.

Next, [audit your first model](./auditing-models).
