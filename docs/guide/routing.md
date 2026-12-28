# Multi-table routing

A store maps a log name to one or more tables, optionally on another connection.

```php
'database' => [
    'driver' => 'database',
    'table'  => 'model_scribe_logs',
    'stores' => [
        'invoices' => [
            'table'      => 'invoice_logs',
            'connection' => 'audit_db', // optional
        ],
        'orders' => [
            'tables' => ['order_logs', 'order_archive_logs'], // writes to both
        ],
    ],
],
```

A model picks a store with `protected string $auditLogName = 'invoices';`.
Log names without a store go to the default table.

## Create the table

```bash
php artisan model-scribe:make-table invoices --table=invoice_logs
```

Without `--table` the table is named `invoices_scribe_logs`, so the name in your
config must match.

::: warning Other connections
The generated migration runs on your default connection. For a store with its
own `connection`, edit the migration to use `Schema::connection('audit_db')`.
:::

## Routing by guard

Models without an `$auditLogName` can be routed by the authenticated guard:

```php
'guard_stores' => [
    'api' => 'invoices',
    'web' => 'orders',
],
```
