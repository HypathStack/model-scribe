<?php

use HypathBel\ModelScribe\DriverManager;
use HypathBel\ModelScribe\Facades\ModelScribe;
use HypathBel\ModelScribe\Models\ScribeLog;
use HypathBel\ModelScribe\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Schema;

class UuidThing extends Model
{
    use HasAuditLog, HasUuids;

    protected $table = 'uuid_things';

    protected $guarded = [];
}

class PlainThing extends Model
{
    use HasAuditLog;

    protected $table = 'plain_things';

    protected $guarded = [];
}

beforeEach(function () {
    Schema::dropIfExists('uuid_things');
    Schema::dropIfExists('plain_things');

    Schema::create('uuid_things', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->string('name');
        $table->timestamps();
    });

    Schema::create('plain_things', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->timestamps();
    });
});

function breakAuditTable(): void
{
    config(['model-scribe.drivers.database.table' => 'missing_audit_table']);
    app(DriverManager::class)->flush();
}

it('audits models with uuid and integer keys side by side', function () {
    $uuid = UuidThing::create(['name' => 'a']);
    $plain = PlainThing::create(['name' => 'b']);

    expect(ScribeLog::forSubject($uuid)->first()->subject->is($uuid))->toBeTrue()
        ->and(ScribeLog::forSubject($plain)->first()->subject->is($plain))->toBeTrue()
        ->and(ScribeLog::with('subject')->get()->pluck('subject')->filter())->toHaveCount(2);
});

it('truncates an oversized or malformed user agent', function () {
    app()->instance('request', Request::create('/x', 'GET', server: [
        'HTTP_USER_AGENT' => "\xB1".str_repeat('é', 400),
    ]));

    PlainThing::create(['name' => 'a']);

    expect(mb_strlen(ScribeLog::first()->user_agent))->toBe(255);
});

it('keeps the model change and reports the error when auditing fails', function () {
    Exceptions::fake();
    breakAuditTable();

    DB::transaction(function () {
        PlainThing::create(['name' => 'first']);
        PlainThing::create(['name' => 'second']);
    });

    expect(PlainThing::count())->toBe(2);
    Exceptions::assertReportedCount(2);
});

it('throws audit errors when throw_on_error is enabled', function () {
    config(['model-scribe.throw_on_error' => true]);
    breakAuditTable();

    expect(fn () => ModelScribe::log(event: 'custom'))->toThrow(QueryException::class);
});

it('still writes to the other stack drivers when one fails', function () {
    Exceptions::fake();
    breakAuditTable();
    $path = sys_get_temp_dir().'/model-scribe-stack.log';
    @unlink($path);

    config([
        'model-scribe.drivers.file.channel' => 'stack_test',
        'logging.channels.stack_test' => ['driver' => 'single', 'path' => $path],
    ]);

    ModelScribe::log(event: 'custom', description: 'survived', driver: 'stack');

    expect(file_get_contents($path))->toContain('survived');
    Exceptions::assertReportedCount(1);
});

it('upgrades integer id columns from v1.0.0 in every configured table', function () {
    foreach (['old_logs', 'old_store_logs'] as $name) {
        Schema::dropIfExists($name);
        Schema::create($name, function (Blueprint $table) {
            $table->id();
            $table->nullableNumericMorphs('causer');
            $table->nullableNumericMorphs('subject');
        });
        DB::table($name)->insert(['subject_type' => 'x', 'subject_id' => 7]);
    }

    config([
        'model-scribe.drivers.database.table' => 'old_logs',
        'model-scribe.drivers.database.stores' => ['other' => ['table' => 'old_store_logs']],
    ]);

    (require __DIR__.'/../database/migrations/upgrade_model_scribe_logs_table.php')->up();

    foreach (['old_logs', 'old_store_logs'] as $name) {
        expect(Schema::getColumnType($name, 'subject_id'))->toContain('char')
            ->and(Schema::getColumnType($name, 'causer_id'))->toContain('char')
            ->and((string) DB::table($name)->value('subject_id'))->toBe('7');
    }
});
