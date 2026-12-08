<?php

use Dotenv\Dotenv;
use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Env;

beforeEach(function () {
    $this->originalEnvironmentKey = Env::get('APP_KEY');
    Env::getRepository()->clear('APP_KEY');
    $this->environmentDirectory = sys_get_temp_dir().'/core-key-'.bin2hex(random_bytes(8));
    mkdir($this->environmentDirectory);
    $this->app->useEnvironmentPath($this->environmentDirectory);
    $this->app->loadEnvironmentFrom('.env');
    config(['app.key' => '', 'app.cipher' => 'AES-256-CBC']);
});

afterEach(function () {
    if ($this->originalEnvironmentKey !== null) {
        Env::getRepository()->set('APP_KEY', $this->originalEnvironmentKey);
    } else {
        Env::getRepository()->clear('APP_KEY');
    }
    @unlink($this->environmentDirectory.'/.env');
    rmdir($this->environmentDirectory);
});

it('creates a usable key once and preserves it on repeated setup', function (string $assignment) {
    $path = $this->app->environmentFilePath();
    file_put_contents($path, "APP_NAME=Core\n{$assignment}\n");

    $this->artisan('app:ensure-key')->assertSuccessful();
    $first = file_get_contents($path);
    $key = Dotenv::parse($first)['APP_KEY'];
    $encrypter = new Encrypter(base64_decode(substr($key, 7)), 'AES-256-CBC');
    $encrypted = $encrypter->encryptString('existing application data');

    // Simulate a new process, including stale empty cached configuration.
    config(['app.key' => '']);
    $this->artisan('app:ensure-key')->assertSuccessful();
    expect(file_get_contents($path))->toBe($first)
        ->and($encrypter->decryptString($encrypted))->toBe('existing application data');
})->with(['APP_KEY=', 'APP_KEY=""', "APP_KEY=''"]);

it('preserves an existing file key even with empty cached configuration', function () {
    $contents = 'APP_KEY="base64:'.base64_encode(random_bytes(32)).'"'."\n";
    file_put_contents($this->app->environmentFilePath(), $contents);

    $this->artisan('app:ensure-key')->assertSuccessful();

    expect(file_get_contents($this->app->environmentFilePath()))->toBe($contents);
});

it('preserves a key supplied by the host or cached configuration', function () {
    config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
    file_put_contents($this->app->environmentFilePath(), "APP_KEY=\n");

    $this->artisan('app:ensure-key')->assertSuccessful();

    expect(file_get_contents($this->app->environmentFilePath()))->toBe("APP_KEY=\n");
});

it('fails without modifying files when the key assignment is missing or duplicated', function (string $contents) {
    file_put_contents($this->app->environmentFilePath(), $contents);

    $this->artisan('app:ensure-key')->assertFailed();

    expect(file_get_contents($this->app->environmentFilePath()))->toBe($contents);
})->with(["APP_NAME=Core\n", "APP_KEY=\nAPP_KEY=\n"]);

it('fails when the environment file is missing', function () {
    $this->artisan('app:ensure-key')->assertFailed();
});

it('preserves a host key even when cached configuration is empty', function () {
    Env::getRepository()->set('APP_KEY', 'base64:'.base64_encode(random_bytes(32)));
    file_put_contents($this->app->environmentFilePath(), "APP_KEY=\n");

    $this->artisan('app:ensure-key')->assertSuccessful();

    expect(file_get_contents($this->app->environmentFilePath()))->toBe("APP_KEY=\n");
});
