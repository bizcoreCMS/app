<?php

namespace App\Console\Commands;

use App\Models\AdminRole;
use App\Models\User;
use App\Services\AdminAuditLogger;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class CreateSuperAdmin extends Command
{
    protected $signature = 'admin:create-super-admin';

    protected $description = 'Provision the first Super Admin using hidden password prompts.';

    public function handle(AdminAuditLogger $auditLogger): int
    {
        $role = AdminRole::query()->where('slug', 'super_admin')->first();
        if (! $role) {
            $this->error('Run php artisan db:seed --class=AdminAccessSeeder before provisioning an administrator.');

            return self::FAILURE;
        }

        if ($role->users()->whereNull('admin_suspended_at')->exists()) {
            $this->error('An active Super Admin already exists. Assign additional roles from the admin portal.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Name'));
        $email = Str::lower(trim((string) $this->ask('Email')));
        $password = (string) $this->secret('Password (input is hidden)');
        $passwordConfirmation = (string) $this->secret('Confirm password (input is hidden)');

        if ($password !== $passwordConfirmation) {
            $this->error('The password confirmation does not match.');

            return self::FAILURE;
        }

        try {
            Validator::make(
                compact('name', 'email', 'password'),
                [
                    'name' => ['required', 'string', 'max:255'],
                    'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
                    'password' => [
                        'required',
                        'string',
                        Password::min(14)->mixedCase()->numbers()->symbols(),
                    ],
                ],
            )->validate();
        } catch (ValidationException $exception) {
            $this->error($exception->validator->errors()->first());

            return self::FAILURE;
        }

        try {
            $user = DB::transaction(function () use ($role, $name, $email, $password, $auditLogger): User {
                $lockedRole = AdminRole::query()
                    ->whereKey($role->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedRole->users()->whereNull('admin_suspended_at')->exists()) {
                    throw ValidationException::withMessages([
                        'admin' => 'An active Super Admin already exists.',
                    ]);
                }

                $user = User::query()->create([
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,
                ]);
                $user->adminRoles()->attach($lockedRole);

                $auditLogger->record(null, 'admin.super_admin.provisioned', $user);

                return $user;
            });
        } catch (ValidationException $exception) {
            $this->error($exception->validator->errors()->first());

            return self::FAILURE;
        }

        $this->info("Super Admin created for {$user->email}. Sign in at /admin.");

        return self::SUCCESS;
    }
}
