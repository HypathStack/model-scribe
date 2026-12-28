# Drivers

Set the default with `MODEL_SCRIBE_DRIVER`, or per model with `$auditDriver`.

## database

Writes to `model_scribe_logs`. Supports [routing](./routing) and
[retention](./pruning).

## file

Writes to a channel from `config/logging.php` (`daily` by default, set with
`MODEL_SCRIBE_LOG_CHANNEL`). Rotation is handled by Laravel.

## stack

Sends each entry to several drivers.

```php
'stack' => [
    'driver'  => 'stack',
    'drivers' => ['database', 'file'],
],
```

## When a write fails

The error is reported to your exception handler and the request carries on, so
that entry is lost. If an operation must not succeed without its audit record,
set `MODEL_SCRIBE_THROW_ON_ERROR=true` and wrap it in a database transaction.
Deadlocks are always thrown. In a `stack`, one failing driver does not stop the
others.

## Custom drivers

No webhook or Elasticsearch driver is included. Implement `DriverInterface` to
add one:

```php
use HypathBel\ModelScribe\Contracts\DriverInterface;
use HypathBel\ModelScribe\DTOs\LogEntry;
use Illuminate\Support\Facades\Http;

class WebhookDriver implements DriverInterface
{
    public function __construct(private array $config) {}

    public function log(LogEntry $entry): void
    {
        Http::post($this->config['url'], [
            'event' => $entry->event->value,
            'log_name' => $entry->logName,
            'properties' => $entry->properties,
        ]);
    }

    public function prune(): int
    {
        return 0;
    }
}
```

Register it in a service provider:

```php
public function boot(): void
{
    ModelScribe::getDriverManager()->extend(
        'webhook',
        fn (array $config) => new WebhookDriver($config),
    );
}
```

Then add it under `drivers` in the config:

```php
'webhook' => ['driver' => 'webhook', 'url' => env('AUDIT_WEBHOOK_URL')],
```

Drivers run synchronously, during the request that changed the model.
