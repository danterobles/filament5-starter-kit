<?php

use App\Filament\Resources\ActivityLogs\ActivityLogResource;
use App\Models\User;
use Database\Seeders\ShieldSeeder;
use Jacobtims\FilamentLogger\Resources\ActivityResource\Pages\ListActivities;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(ShieldSeeder::class);
});

it('uses the local resource subclass', function () {
    expect(config('filament-logger.activity_resource'))->toBe(ActivityLogResource::class)
        ->and(ListActivities::getResource())->toBe(ActivityLogResource::class);
});

it('denies access to the activity log without its view permission', function () {
    $this->actingAs(User::factory()->create())
        ->get(ActivityLogResource::getUrl(panel: 'admin'))
        ->assertForbidden();
});

it('allows access to the activity log with its view permission', function () {
    $this->actingAs(User::factory()->create()->givePermissionTo('ViewAny:Activity'))
        ->get(ActivityLogResource::getUrl(panel: 'admin'))
        ->assertSuccessful();
});

it('filters activities by old properties without errors', function () {
    $this->actingAs(User::factory()->create()->givePermissionTo('ViewAny:Activity'));

    $match = activity()->withProperties(['old' => ['name' => 'alpha']])->log('match');
    $other = activity()->withProperties(['old' => ['name' => 'beta']])->log('other');

    Livewire::test(ListActivities::class)
        ->filterTable('properties->old', ['old' => 'alpha'])
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$match])
        ->assertCanNotSeeTableRecords([$other]);
});

it('filters activities by new properties without errors', function () {
    $this->actingAs(User::factory()->create()->givePermissionTo('ViewAny:Activity'));

    $match = activity()->withProperties(['attributes' => ['name' => 'alpha']])->log('match');
    $other = activity()->withProperties(['attributes' => ['name' => 'beta']])->log('other');

    Livewire::test(ListActivities::class)
        ->filterTable('properties->attributes', ['new' => 'alpha'])
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$match])
        ->assertCanNotSeeTableRecords([$other]);
});
