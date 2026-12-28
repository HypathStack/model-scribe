# Manual logging

Record actions that are not tied to a model lifecycle.

```php
use HypathBel\ModelScribe\Enums\ScribeEvent;
use HypathBel\ModelScribe\Facades\ModelScribe;

ModelScribe::log(
    event: ScribeEvent::Custom,
    logName: 'system',
    description: 'User started a bulk export',
    causer: auth()->user(),
    properties: ['format' => 'csv', 'rows' => 1200],
    tags: ['export'],
);
```

Manual entries do **not** capture the causer or the request context on their own.
Pass `causer` yourself.

A string that is not a `ScribeEvent` value is stored as `custom`, and the string
itself is discarded. Put it in `description` if you need it.
