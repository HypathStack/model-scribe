# Retention and pruning

Configure retention under `drivers.database.retention`.

| `type` | Effect |
|---|---|
| `permanent` (default) | nothing is deleted |
| `days` | deletes records older than `days` |
| `rotating` | keeps the latest `keep` records in each table |

The same policy applies to the default table and every store.

```bash
php artisan model-scribe:prune
php artisan model-scribe:prune --driver=database
```

Pruning is not scheduled for you. In `routes/console.php`:

```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('model-scribe:prune --driver=database')->daily();
```

Passing `--driver=database` matters when your default driver is `file`, which
has nothing to prune.
