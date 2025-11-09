<?php

use App\Models\User;
use App\Services\GoogleDrive\DriveOAuthManager;
use Illuminate\Support\Facades\Artisan;
use Inertia\Testing\AssertableInertia as Assert;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

afterEach(function (): void {
    Mockery::close();
});

it('forbids non super admins from accessing drive settings', function () {
    $user = User::factory()->admin()->create();

    $this->actingAs($user)
        ->get(route('settings.drive'))
        ->assertForbidden();
});

it('shows drive settings page to super admins', function () {
    $user = User::factory()->superAdmin()->create();

    $manager = Mockery::mock(DriveOAuthManager::class);
    $manager->shouldReceive('hasConfiguredCredentials')->once()->andReturn(true);
    $manager->shouldReceive('createAuthorizationUrl')->once()->andReturn('https://example.com/auth');

    $this->app->instance(DriveOAuthManager::class, $manager);

    $this->actingAs($user)
        ->get(route('settings.drive'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('settings/drive')
            ->where('authorization_url', 'https://example.com/auth')
            ->where('credentials_ready', true)
        );
});

it('stores a new refresh token via the drive settings form', function () {
    $user = User::factory()->superAdmin()->create();

    $envDirectory = storage_path('framework/testing');
    if (!is_dir($envDirectory)) {
        mkdir($envDirectory, 0755, true);
    }

    $envPath = $envDirectory . '/drive-env';
    file_put_contents($envPath, "LOGBOOK_DRIVE_OAUTH_REFRESH_TOKEN=\"old-token\"\n");

    config([
        'logbook.drive.env_path' => $envPath,
        'logbook.drive.oauth_refresh_token' => 'old-token',
    ]);

    Artisan::shouldReceive('call')
        ->once()
        ->with('optimize:clear')
        ->andReturnTrue();

    $manager = Mockery::mock(DriveOAuthManager::class);
    $manager->shouldReceive('hasConfiguredCredentials')->once()->andReturn(true);
    $manager->shouldReceive('exchangeAuthorizationCode')
        ->once()
        ->with('4/example-code')
        ->andReturn(['refresh_token' => '1//new-token']);

    $this->app->instance(DriveOAuthManager::class, $manager);

    $this->actingAs($user)
        ->from(route('settings.drive'))
        ->post(route('settings.drive.exchange'), [
            'code' => '4/example-code',
        ])
        ->assertRedirect(route('settings.drive'))
        ->assertSessionHas('drive_oauth.success');

    expect(config('logbook.drive.oauth_refresh_token'))->toBe('1//new-token');
    expect(file_get_contents($envPath))->toContain('LOGBOOK_DRIVE_OAUTH_REFRESH_TOKEN="1//new-token"');
});
