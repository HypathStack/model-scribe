# Known limitations

| Area | Current behavior |
|---|---|
| Laravel 11 | Allowed by `composer.json`, but the trait throws |
| Batching | Every entry gets its own `batch_uuid`; there is no API to group operations |
| Hidden attributes | `$hidden` attributes are recorded |
| Cast attributes | For arrays, `old` is decoded while `attributes` is a JSON string |
| `retrieved` event | Defined in `ScribeEvent`, never recorded |
| Manual logs | No automatic causer or request context; unknown event names become `custom` |
| Console and queues | URL, IP and user agent hold placeholder request values |
| Queued writes | Not supported |
