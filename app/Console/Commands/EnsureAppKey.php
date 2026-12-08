<?php

namespace App\Console\Commands;

use Dotenv\Dotenv;
use Illuminate\Console\Command;
use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Env;

class EnsureAppKey extends Command
{
    protected $signature = 'app:ensure-key';

    protected $description = 'Generate an application key only when no key is configured';

    public function handle(): int
    {
        // Includes keys supplied by the host environment or cached configuration.
        if (filled(config('app.key')) || filled(Env::get('APP_KEY'))) {
            $this->info('Application key already configured; preserved.');

            return self::SUCCESS;
        }

        $path = $this->laravel->environmentFilePath();
        $file = is_file($path) ? fopen($path, 'r+') : false;

        if ($file === false) {
            $this->error('A writable environment file is required.');

            return self::FAILURE;
        }

        try {
            if (! flock($file, LOCK_EX)) {
                $this->error('Unable to lock the environment file.');

                return self::FAILURE;
            }

            $contents = stream_get_contents($file);
            if ($contents === false) {
                return self::FAILURE;
            }

            // Inspect the file too: cached configuration may contain an old empty key.
            $values = Dotenv::parse($contents);
            if (filled($values['APP_KEY'] ?? null)) {
                $this->info('Application key already exists in the environment file; preserved.');

                return self::SUCCESS;
            }

            $key = 'base64:'.base64_encode(Encrypter::generateKey(config('app.cipher')));
            $updated = preg_replace('/^[\t ]*(?:export[\t ]+)?APP_KEY[\t ]*=.*$/m', 'APP_KEY='.$key, $contents, -1, $count);

            if ($updated === null || $count !== 1) {
                $this->error('Expected exactly one empty APP_KEY assignment; environment file unchanged.');

                return self::FAILURE;
            }

            rewind($file);
            if (fwrite($file, $updated) !== strlen($updated) || ! ftruncate($file, strlen($updated)) || ! fflush($file)) {
                $this->error('Unable to save the application key.');

                return self::FAILURE;
            }

            config(['app.key' => $key]);
            $this->info('Application key generated.');

            return self::SUCCESS;
        } finally {
            flock($file, LOCK_UN);
            fclose($file);
        }
    }
}
