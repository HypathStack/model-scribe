<?php

use HypathBel\ModelScribe\Facades\ModelScribe;
use HypathBel\ModelScribe\Models\ScribeLog;
use HypathBel\ModelScribe\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Secretive extends Model
{
    use HasAuditLog, SoftDeletes;

    protected $table = 'secretives';

    protected $guarded = [];

    protected $hidden = ['password'];

    protected array $auditEvents = ['created', 'updated', 'deleted', 'restored'];
}

class OptedIn extends Secretive
{
    protected array $auditAttributes = ['name', 'password'];
}

beforeEach(function () {
    Schema::create('secretives', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('password');
        $table->timestamps();
        $table->softDeletes();
    });
});

it('never records hidden attributes by default', function () {
    $model = Secretive::create(['name' => 'ana', 'password' => 'top-secret-1']);
    $model->update(['name' => 'eva', 'password' => 'top-secret-2']);
    $model->delete();
    $model->restore();

    $logs = ScribeLog::all();

    expect($logs->pluck('event'))->toContain('created', 'updated', 'deleted', 'restored')
        ->and($logs->pluck('properties')->toJson())->not->toContain('password')
        ->and($logs->pluck('properties')->toJson())->not->toContain('top-secret');
});

it('still records that an update happened when only hidden attributes change', function () {
    $model = Secretive::create(['name' => 'ana', 'password' => 'a']);
    $model->update(['password' => 'b']);

    expect(ScribeLog::forEvent('updated')->count())->toBe(1);
});

it('records a hidden attribute that is explicitly listed', function () {
    OptedIn::create(['name' => 'ana', 'password' => 'listed']);

    expect(ScribeLog::first()->new_attributes)->toHaveKey('password', 'listed');
});

it('puts model events into the current batch', function () {
    ModelScribe::batch(function () {
        Secretive::create(['name' => 'ana', 'password' => 'a']);
        Secretive::create(['name' => 'eva', 'password' => 'b']);
    });

    expect(ScribeLog::pluck('batch_uuid')->unique())->toHaveCount(1);
});
