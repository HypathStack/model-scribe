# API

## `ModelScribe` facade

| Method | Returns |
|---|---|
| `log($event, $logName = 'default', $description = null, $subject = null, $causer = null, $properties = [], $tags = [], $driver = null)` | `void` |
| `batch(Closure $callback)` | the callback's result |
| `prune(?string $driver = null)` | `int`, records deleted |
| `getDriverManager()` | `DriverManager` |

## `DriverInterface`

```php
public function log(LogEntry $entry): void;
public function prune(): int;
```

## `LogEntry`

Read-only properties: `event`, `logName`, `description`, `subject`, `causer`,
`properties`, `tags`, `url`, `ipAddress`, `userAgent`, `batchUuid`.

## `ScribeLog`

Scopes: `forSubject`, `forCauser`, `forEvent`, `inLog`.
Relations: `subject`, `causer`.
Accessors: `old_attributes`, `new_attributes`.

## Commands

| Command | Purpose |
|---|---|
| `model-scribe:make-table {name} {--table=}` | create a migration for a store |
| `model-scribe:prune {--driver=}` | apply the retention policy |
