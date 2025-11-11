<?php

use App\Data\Logbook\LogbookData;
use App\Models\Logbook;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('includes the drive report url in the logbook data transfer object', function (): void {
    $logbook = Logbook::factory()->create([
        'shift_id' => null,
        'drive_report_url' => 'https://drive.google.com/file/d/example-report',
    ]);

    $data = LogbookData::fromModel($logbook);

    expect($data->drive_report_url)->toBe('https://drive.google.com/file/d/example-report');
});
