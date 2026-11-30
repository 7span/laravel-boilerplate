<?php

declare(strict_types=1);

use App\Rules\MediaRule;
use App\Traits\ApiResponser;
use Illuminate\Http\Request;
use Illuminate\Mail\Mailable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Validator;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Validation\ValidatesRequests;

arch()->preset()->php();

arch()->preset()->security()
    ->ignoring('Database');

arch('every file declares strict types')
    ->expect('App')
    ->toUseStrictTypes();

arch('env() is only called inside config files')
    ->expect('App')
    ->not->toUse('env');

arch('no dd, ddd or exit leftovers')
    ->expect('App')
    ->not->toUse(['dd', 'ddd', 'exit']);

arch('traits folder only holds traits')
    ->expect('App\Traits')
    ->toBeTraits();

arch('controllers extend the base controller')
    ->expect('App\Http\Controllers')
    ->classes()
    ->toExtend(Controller::class)
    ->ignoring(Controller::class);

arch('controllers have the Controller suffix')
    ->expect('App\Http\Controllers')
    ->classes()
    ->toHaveSuffix('Controller');

arch('API controllers return responses through the ApiResponser trait')
    ->expect('App\Http\Controllers\Api')
    ->classes()
    ->toUseTrait(ApiResponser::class);

arch('controllers are only used by other controllers and routes')
    ->expect('App\Http\Controllers')
    ->toOnlyBeUsedIn('App\Http\Controllers');

arch('controllers do not run raw DB queries or inline validation')
    ->expect('App\Http\Controllers')
    ->not->toUse([
        DB::class,
        Validator::class,
        ValidatesRequests::class,
        'request',
        'validator',
    ]);

arch('controllers send email through notifications, not mailables')
    ->expect('App\Http\Controllers')
    ->not->toUse([
        Mail::class,
        'App\Mail',
    ]);

arch('services send email through notifications, not mailables')
    ->expect('App\Services')
    ->not->toUse([
        Mail::class,
        'App\Mail',
    ]);

arch('nothing outside controllers is named Controller')
    ->expect('App')
    ->not->toHaveSuffix('Controller')
    ->ignoring('App\Http\Controllers');

arch('form requests extend FormRequest and define rules')
    ->expect('App\Http\Requests')
    ->classes()
    ->toExtend(FormRequest::class)
    ->toHaveMethod('rules');

arch('form requests are only used in the HTTP layer')
    ->expect('App\Http\Requests')
    ->toOnlyBeUsedIn('App\Http');

arch('only form requests extend FormRequest')
    ->expect('App')
    ->not->toExtend(FormRequest::class)
    ->ignoring('App\Http\Requests');

arch('resources extend JsonResource')
    ->expect('App\Http\Resources')
    ->classes()
    ->toExtend(JsonResource::class);

arch('resources are only built in the HTTP layer and services')
    ->expect('App\Http\Resources')
    ->toOnlyBeUsedIn(['App\Http', 'App\Services']);

arch('services have the Service suffix')
    ->expect('App\Services')
    ->classes()
    ->toHaveSuffix('Service');

arch('services receive plain inputs, not the HTTP request')
    ->expect('App\Services')
    ->not->toUse([
        Request::class,
        'App\Http\Controllers',
        'App\Http\Requests',
    ]);

arch('models extend Eloquent Model')
    ->expect('App\Models')
    ->classes()
    ->toExtend(Model::class)
    ->ignoring('App\Models\Scopes');

arch('models do not have the Model suffix')
    ->expect('App\Models')
    ->classes()
    ->not->toHaveSuffix('Model');

arch('only models extend Eloquent Model')
    ->expect('App')
    ->not->toExtend(Model::class)
    ->ignoring('App\Models');

arch('models do not depend on the HTTP layer')
    ->expect('App\Models')
    ->not->toUse('App\Http');

arch('enums are backed enums')
    ->expect('App\Enums')
    ->toBeEnums()
    ->toImplement(BackedEnum::class);

arch('enums only live in the Enums folder')
    ->expect('App')
    ->not->toBeEnums()
    ->ignoring('App\Enums');

arch('jobs are queued and have a handle method')
    ->expect('App\Jobs')
    ->classes()
    ->toImplement(ShouldQueue::class)
    ->toHaveMethod('handle');

arch('console commands extend Command and have a handle method')
    ->expect('App\Console\Commands')
    ->classes()
    ->toExtend(Command::class)
    ->toHaveMethod('handle');

arch('only console commands extend Command')
    ->expect('App')
    ->not->toExtend(Command::class)
    ->ignoring('App\Console\Commands');

arch('mailables extend Mailable and are queued')
    ->expect('App\Mail')
    ->classes()
    ->toExtend(Mailable::class)
    ->toImplement(ShouldQueue::class);

arch('notifications extend Notification and are queued')
    ->expect('App\Notifications')
    ->classes()
    ->toExtend(Notification::class)
    ->toImplement(ShouldQueue::class);

arch('only notifications extend Notification')
    ->expect('App')
    ->not->toExtend(Notification::class)
    ->ignoring('App\Notifications');

arch('validation rules implement ValidationRule')
    ->expect('App\Rules')
    ->classes()
    ->toImplement(ValidationRule::class)
    ->ignoring(MediaRule::class);

arch('policies have the Policy suffix')
    ->expect('App\Policies')
    ->classes()
    ->toHaveSuffix('Policy');

arch('observers have the Observer suffix')
    ->expect('App\Observers')
    ->classes()
    ->toHaveSuffix('Observer');

arch('exports have the Export suffix')
    ->expect('App\Exports')
    ->classes()
    ->toHaveSuffix('Export');

arch('middleware have a handle method')
    ->expect('App\Http\Middleware')
    ->classes()
    ->toHaveMethod('handle');

arch('listeners have a handle method')
    ->expect('App\Listeners')
    ->classes()
    ->toHaveMethod('handle');

arch('providers extend ServiceProvider and have the ServiceProvider suffix')
    ->expect('App\Providers')
    ->toExtend(ServiceProvider::class)
    ->toHaveSuffix('ServiceProvider');

arch('exceptions implement Throwable')
    ->expect('App\Exceptions')
    ->classes()
    ->toImplement(Throwable::class);

arch('only the Exceptions folder holds throwables')
    ->expect('App')
    ->not->toImplement(Throwable::class)
    ->ignoring('App\Exceptions');
