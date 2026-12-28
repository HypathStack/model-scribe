<?php

namespace HypathBel\ModelScribe;

use HypathBel\ModelScribe\Contracts\DriverInterface;
use HypathBel\ModelScribe\Drivers\DatabaseDriver;
use HypathBel\ModelScribe\Drivers\FileDriver;
use HypathBel\ModelScribe\Drivers\StackDriver;
use HypathBel\ModelScribe\DTOs\LogEntry;
use Illuminate\Database\DeadlockException;
use Illuminate\Database\DetectsConcurrencyErrors;
use InvalidArgumentException;
use Throwable;

class DriverManager
{
    use DetectsConcurrencyErrors;

    /** @var array<string, DriverInterface> */
    protected array $resolved = [];

    public function driver(?string $name = null): DriverInterface
    {
        $name ??= config('model-scribe.default', 'database');

        if (isset($this->resolved[$name])) {
            return $this->resolved[$name];
        }

        return $this->resolved[$name] = $this->make($name);
    }

    /**
     * Send an entry to a driver. Failures are reported instead of thrown, so
     * auditing does not break the request, unless throw_on_error is enabled.
     */
    public function write(?string $name, LogEntry $entry): void
    {
        try {
            $this->driver($name)->log($entry);
        } catch (Throwable $e) {
            // A deadlock rolls back the caller's transaction: never hide it.
            if (config('model-scribe.throw_on_error', false)
                || $e instanceof DeadlockException
                || $this->causedByConcurrencyError($e)) {
                throw $e;
            }

            report($e);
        }
    }

    protected function make(string $name): DriverInterface
    {
        $config = config("model-scribe.drivers.{$name}");

        if (! is_array($config)) {
            throw new InvalidArgumentException(
                "ModelScribe driver [{$name}] is not configured."
            );
        }

        $driverType = $config['driver'] ?? $name;

        return match ($driverType) {
            'database' => new DatabaseDriver($config),
            'file' => new FileDriver($config),
            'stack' => new StackDriver($config, $this),
            default => $this->makeCustomDriver($driverType, $config),
        };
    }

    /**
     * Allow third-party drivers registered via extend().
     *
     * @var array<string, \Closure>
     */
    protected array $customCreators = [];

    public function extend(string $driver, \Closure $callback): static
    {
        $this->customCreators[$driver] = $callback;

        return $this;
    }

    protected function makeCustomDriver(string $driver, array $config): DriverInterface
    {
        if (isset($this->customCreators[$driver])) {
            return ($this->customCreators[$driver])($config, $this);
        }

        throw new InvalidArgumentException(
            "ModelScribe driver [{$driver}] is not supported."
        );
    }

    /** Flush resolved driver cache (useful in tests). */
    public function flush(): void
    {
        $this->resolved = [];
    }
}
