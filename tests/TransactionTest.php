<?php

use HypathBel\ModelScribe\DriverManager;
use HypathBel\ModelScribe\Facades\ModelScribe;
use HypathBel\ModelScribe\Models\ScribeLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;

// No schema changes here: on MySQL they would end the surrounding transaction.
it('leaves the transaction usable after a failed audit write', function () {
    Exceptions::fake();

    DB::transaction(function () {
        ModelScribe::log(event: 'custom', description: 'before');

        config(['model-scribe.drivers.database.table' => 'missing_audit_table']);
        app(DriverManager::class)->flush();
        ModelScribe::log(event: 'custom', description: 'lost');

        config(['model-scribe.drivers.database.table' => 'model_scribe_logs']);
        app(DriverManager::class)->flush();
        ModelScribe::log(event: 'custom', description: 'after');
    });

    expect(ScribeLog::orderBy('id')->pluck('description')->all())->toBe(['before', 'after']);
    Exceptions::assertReportedCount(1);
});
