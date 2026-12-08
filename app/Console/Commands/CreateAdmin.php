<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Rules\PublicEmailDomain;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Create an administrator using interactive, hidden password prompts';

    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error(__('core.admin.interactive_required'));

            return self::FAILURE;
        }
        $data = [
            'name' => $this->ask(__('core.fields.name')),
            'email' => $this->ask(__('core.fields.email')),
            'password' => $this->secret(__('core.fields.password'), false),
            'password_confirmation' => $this->secret(__('core.fields.password_confirmation'), false),
        ];
        $passwordRule = Password::min(12)->mixedCase()->numbers()->symbols();
        if (app()->isProduction()) {
            $passwordRule->uncompromised();
        }
        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', new PublicEmailDomain, 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', $passwordRule],
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }
        DB::transaction(function () use ($validator): void {
            (new RolePermissionSeeder)->run();
            $user = User::create(collect($validator->validated())->only(['name', 'email', 'password'])->all());
            $user->assignRole('admin');
        });
        $this->info(__('core.admin.created'));

        return self::SUCCESS;
    }
}
