# Installation

## Requirements

- PHP 8.3 or later
- Laravel 12 or 13

::: warning Laravel 11
`composer.json` allows Laravel 11, but the trait fails there with
`Call to undefined method ...::whenBooted()`.
:::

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

Next, [audit your first model](./auditing-models).
