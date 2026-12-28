# Known limitations

| Area | Current behavior |
|---|---|
| Cast attributes | For arrays, `old` is decoded while `attributes` is a JSON string |
| `retrieved` event | Defined in `ScribeEvent`, never recorded |
| Manual logs | No automatic causer or request context; unknown event names become `custom` |
| Console and queues | URL, IP and user agent hold placeholder request values |
| Queued writes | Not supported |
