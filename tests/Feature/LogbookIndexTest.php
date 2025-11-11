<?php

use App\Models\Logbook;
use App\Models\Shift;
use App\Models\User;
use App\Models\WorkLocation;
use Illuminate\Support\Collection;
use Inertia\Testing\AssertableInertia as Assert;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('employees only see their own logbooks on the index page', function () {
    $workLocation = WorkLocation::factory()->create();
    $shift = Shift::factory()->create([
        'work_location_id' => $workLocation->getKey(),
    ]);

    $employee = User::factory()->create();
    $anotherEmployee = User::factory()->create();

    $ownLogbook = Logbook::factory()
        ->for($employee, 'technician')
        ->create([
            'work_location_id' => $workLocation->getKey(),
            'shift_id' => $shift->getKey(),
        ]);

    Logbook::factory()
        ->for($anotherEmployee, 'technician')
        ->create([
            'work_location_id' => $workLocation->getKey(),
            'shift_id' => $shift->getKey(),
        ]);

    $response = $this
        ->actingAs($employee)
        ->get(route('logbooks.index'));

    $response
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('logbook/index')
            ->where('logbooks.data', fn ($data) => $data instanceof Collection && $data->pluck('id')->all() === [$ownLogbook->getKey()])
        );
});
