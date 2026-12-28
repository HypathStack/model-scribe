# Querying logs

`ScribeLog` is a regular Eloquent model.

```php
use HypathBel\ModelScribe\Models\ScribeLog;

ScribeLog::forSubject($order)->latest('id')->get();
ScribeLog::forCauser($user)->get();
ScribeLog::forEvent('updated')->inLog('orders')->get();

$log = ScribeLog::forSubject($order)->forEvent('updated')->latest('id')->first();
$log->old_attributes;
$log->new_attributes;
```

## Routed tables

`ScribeLog` reads the default table. For a [routed store](./routing), name the
table:

```php
(new ScribeLog)->setTable('invoice_logs')->newQuery()->get();
```

For a store on another connection, call `setConnection()` as well.
