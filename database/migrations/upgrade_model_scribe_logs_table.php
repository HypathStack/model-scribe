<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Turns the integer causer_id and subject_id columns created by v1.0.0 into
 * strings, so models with UUID or ULID keys can be audited.
 */
return new class extends Migration
{
    public function up(): void
    {
        $config = config('model-scribe.drivers.database', []);
        $connection = $config['connection'] ?? null;

        $targets = [[$connection, $config['table'] ?? 'model_scribe_logs']];

        foreach ($config['stores'] ?? [] as $store) {
            foreach ((array) ($store['tables'] ?? $store['table'] ?? []) as $table) {
                $targets[] = [$store['connection'] ?? $connection, $table];
            }
        }

        foreach ($targets as [$targetConnection, $table]) {
            $schema = Schema::connection($targetConnection);

            foreach (['causer_id', 'subject_id'] as $column) {
                if ($schema->hasColumn($table, $column) && str_contains($schema->getColumnType($table, $column), 'int')) {
                    $schema->table($table, function (Blueprint $blueprint) use ($column) {
                        $blueprint->string($column)->nullable()->change();
                    });
                }
            }
        }
    }
};
