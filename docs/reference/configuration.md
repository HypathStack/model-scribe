# Configuration

Published to `config/model-scribe.php`.

| Key | Env variable | Default |
|---|---|---|
| `default` | `MODEL_SCRIBE_DRIVER` | `database` |
| `drivers.database.connection` | `MODEL_SCRIBE_DB_CONNECTION` | app default |
| `drivers.database.table` | `MODEL_SCRIBE_TABLE` | `model_scribe_logs` |
| `drivers.database.stores` | | `[]` |
| `drivers.database.retention.type` | `MODEL_SCRIBE_RETENTION` | `permanent` |
| `drivers.database.retention.days` | `MODEL_SCRIBE_RETENTION_DAYS` | `90` |
| `drivers.database.retention.keep` | `MODEL_SCRIBE_RETENTION_KEEP` | `500` |
| `drivers.file.channel` | `MODEL_SCRIBE_LOG_CHANNEL` | `daily` |
| `drivers.stack.drivers` | | `['database', 'file']` |
| `throw_on_error` | `MODEL_SCRIBE_THROW_ON_ERROR` | `false` |
| `capture_request_context` | | `true` |
| `auth_guard` | | `null` (default guard) |
| `guard_stores` | | `[]` |

The `auth_guard` keys inside individual drivers and stores are not read. Only
the top-level `auth_guard` has an effect.
