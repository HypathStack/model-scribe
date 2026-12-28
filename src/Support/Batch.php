<?php

namespace HypathBel\ModelScribe\Support;

use Closure;
use Illuminate\Support\Str;

/**
 * Holds the batch UUID shared by every entry logged inside a batch.
 */
class Batch
{
    protected ?string $uuid = null;

    public function uuid(): ?string
    {
        return $this->uuid;
    }

    /**
     * Run the callback inside a batch. Nested calls join the outer batch.
     */
    public function run(Closure $callback): mixed
    {
        $previous = $this->uuid;
        $this->uuid ??= (string) Str::uuid();

        try {
            return $callback();
        } finally {
            $this->uuid = $previous;
        }
    }
}
