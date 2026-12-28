<?php

namespace HypathBel\ModelScribe;

use Closure;
use HypathBel\ModelScribe\DTOs\LogEntry;
use HypathBel\ModelScribe\Enums\ScribeEvent;
use HypathBel\ModelScribe\Support\Batch;
use Illuminate\Database\Eloquent\Model;

/**
 * Main class backing the ModelScribe facade.
 * Can also be used directly via dependency injection.
 */
class ModelScribe
{
    public function __construct(
        protected DriverManager $manager,
        protected Batch $batch = new Batch,
    ) {}

    /**
     * Manually log an arbitrary event — useful outside of Eloquent observers.
     */
    public function log(
        ScribeEvent|string $event,
        string $logName = 'default',
        ?string $description = null,
        ?Model $subject = null,
        ?Model $causer = null,
        array $properties = [],
        array $tags = [],
        ?string $driver = null,
    ): void {
        if (is_string($event)) {
            $event = ScribeEvent::tryFrom($event) ?? ScribeEvent::Custom;
        }

        $entry = new LogEntry(
            event: $event,
            logName: $logName,
            description: $description,
            subject: $subject,
            causer: $causer,
            properties: $properties,
            tags: $tags,
            batchUuid: $this->batch->uuid(),
        );

        $this->manager->driver($driver)->log($entry);
    }

    /**
     * Give every entry logged inside the callback the same batch UUID.
     */
    public function batch(Closure $callback): mixed
    {
        return $this->batch->run($callback);
    }

    /**
     * Prune stale records from all configured drivers.
     */
    public function prune(?string $driver = null): int
    {
        return $this->manager->driver($driver)->prune();
    }

    /**
     * Access the underlying driver manager to register custom drivers.
     */
    public function getDriverManager(): DriverManager
    {
        return $this->manager;
    }
}
