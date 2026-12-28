# Auditing models

```php
use HypathBel\ModelScribe\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasAuditLog;
}
```

By default `created`, `updated` and `deleted` are recorded.

::: danger Sensitive attributes
Every attribute is stored, **including those in `$hidden`** such as password
hashes and tokens. On models that hold secrets, list the attributes you want in
`$auditAttributes`.
:::

## Options

```php
class Order extends Model
{
    use HasAuditLog;

    // created, updated, deleted, restored
    protected array $auditEvents = ['created', 'updated'];

    // Per event. An event that is not listed records every attribute.
    protected array $auditAttributes = [
        'created' => ['status', 'total_price'],
        'updated' => ['status', 'total_price'],
    ];

    // Log name, used for multi-table routing
    protected string $auditLogName = 'orders';

    // Driver for this model
    protected ?string $auditDriver = 'database';

    // Tags stored with every entry
    protected array $auditTags = ['warehouse-A'];
}
```

A flat list such as `['status', 'total_price']` applies to every event.

## Restored events

For models using `SoftDeletes`, add `restored` to the list:

```php
protected array $auditEvents = ['created', 'updated', 'deleted', 'restored'];
```

## What is stored

| Event | `properties.old` | `properties.attributes` |
|---|---|---|
| `created`, `restored` | empty | the model's attributes |
| `updated` | previous values of changed attributes | new values |
| `deleted` | the model's attributes | empty |

Each entry also stores the authenticated user (`causer`), the model
(`subject`), tags, and the request URL, IP address and user agent.
