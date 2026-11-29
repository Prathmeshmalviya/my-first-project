<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

#[Signature('app:create-admin-user {name?} {email?}')]
#[Description('Create or promote an administrator account without exposing a password in shell history.')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Run this command interactively so the password can be entered securely.');

            return self::FAILURE;
        }

        $name = trim((string) ($this->argument('name') ?: $this->ask('Administrator name')));
        $email = trim((string) ($this->argument('email') ?: $this->ask('Administrator email')));

        try {
            Validator::make(compact('name', 'email'), [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
            ])->validate();
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $messages) {
                foreach ($messages as $message) {
                    $this->error($message);
                }
            }

            return self::FAILURE;
        }

        $role = Role::query()->where('name', Role::SUPER_ADMIN)->first();

        if ($role === null) {
            $this->error('Administrator roles are not seeded. Run the database seeders after migrations.');

            return self::FAILURE;
        }

        $user = User::query()->where('email', $email)->first();
        $created = $user === null;

        if ($user !== null && ! $user->hasRole(Role::SUPER_ADMIN) && ! $this->confirm(
            'This account already exists. Grant it Super Admin access?',
            false,
        )) {
            $this->info('No account changes were made.');

            return self::SUCCESS;
        }

        if ($user === null) {
            $password = (string) $this->secret('Password (minimum 12 characters)');
            $confirmation = (string) $this->secret('Confirm password');

            if (mb_strlen($password) < 12 || ! hash_equals($password, $confirmation)) {
                $this->error('The password must contain at least 12 characters and both entries must match.');

                return self::FAILURE;
            }

            $user = User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
            ]);
        }

        $user->roles()->syncWithoutDetaching([$role->getKey()]);

        ActivityLog::query()->create([
            'user_id' => $user->getKey(),
            'action' => 'admin.provisioned',
            'description' => 'Super Admin access was provisioned through Artisan.',
        ]);

        $this->info($created ? 'Super Admin account created.' : 'Super Admin role assigned.');

        return self::SUCCESS;
    }
}
