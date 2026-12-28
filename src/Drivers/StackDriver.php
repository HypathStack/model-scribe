<?php

namespace HypathBel\ModelScribe\Drivers;

use HypathBel\ModelScribe\Contracts\DriverInterface;
use HypathBel\ModelScribe\DriverManager;
use HypathBel\ModelScribe\DTOs\LogEntry;
use Throwable;

class StackDriver implements DriverInterface
{
    /** @var DriverInterface[] */
    protected array $drivers;

    public function __construct(protected array $config, DriverManager $manager)
    {
        $driverNames = $config['drivers'] ?? [];
        $this->drivers = array_map(
            fn (string $name) => $manager->driver($name),
            $driverNames
        );
    }

    public function log(LogEntry $entry): void
    {
        $failure = null;

        // One failing driver must not stop the others.
        foreach ($this->drivers as $driver) {
            try {
                $driver->log($entry);
            } catch (Throwable $e) {
                $failure ??= $e;
            }
        }

        if ($failure) {
            throw $failure;
        }
    }

    public function prune(): int
    {
        return array_sum(
            array_map(fn (DriverInterface $d) => $d->prune(), $this->drivers)
        );
    }
}
