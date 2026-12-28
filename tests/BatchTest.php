<?php

use HypathBel\ModelScribe\Facades\ModelScribe;
use HypathBel\ModelScribe\Models\ScribeLog;

function logCustom(): void
{
    ModelScribe::log(event: 'custom');
}

function batchIds(): array
{
    return ScribeLog::orderBy('id')->pluck('batch_uuid')->all();
}

it('shares one batch uuid inside a batch and returns the callback result', function () {
    $result = ModelScribe::batch(function () {
        logCustom();
        logCustom();

        return 'done';
    });

    logCustom();

    [$first, $second, $outside] = batchIds();

    expect($result)->toBe('done')
        ->and($first)->toBe($second)
        ->and($outside)->not->toBe($first);
});

it('keeps the outer batch uuid in nested batches', function () {
    ModelScribe::batch(function () {
        logCustom();
        ModelScribe::batch(fn () => logCustom());
        logCustom();
    });

    expect(array_unique(batchIds()))->toHaveCount(1);
});

it('closes the batch when the callback throws', function () {
    expect(fn () => ModelScribe::batch(function () {
        logCustom();

        throw new RuntimeException('boom');
    }))->toThrow(RuntimeException::class);

    logCustom();

    expect(array_unique(batchIds()))->toHaveCount(2);
});
