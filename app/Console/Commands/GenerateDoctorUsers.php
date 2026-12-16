<?php

namespace App\Console\Commands;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class GenerateDoctorUsers extends Command
{
    protected $signature = 'doctors:generate-users {--password= : Optional default password for generated accounts}';

    protected $description = 'Create user accounts for existing doctors that do not yet have one';

    public function handle(): int
    {
        if (! Schema::hasTable('doctors') || ! Schema::hasTable('users')) {
            $this->error('Required doctors or users table does not exist.');
            return self::FAILURE;
        }

        $doctors = Doctor::orderBy('id')->get();

        if ($doctors->isEmpty()) {
            $this->info('No doctors found in the database.');
            return self::SUCCESS;
        }

        $hasUserIdColumn = Schema::hasColumn('doctors', 'user_id');
        $hasRoleColumn = Schema::hasColumn('users', 'role');
        $hasEmailVerifiedAt = Schema::hasColumn('users', 'email_verified_at');
        $customPassword = $this->option('password');

        $createdCount = 0;
        $linkedCount = 0;
        $skippedCount = 0;
        $generatedAccounts = [];

        foreach ($doctors as $doctor) {
            if ($hasUserIdColumn && ! empty($doctor->user_id)) {
                $existingById = User::find($doctor->user_id);
                if ($existingById) {
                    if ($hasRoleColumn && $existingById->role !== 'doctor') {
                        $existingById->update(['role' => 'doctor']);
                    }
                    $skippedCount++;
                    continue;
                }
            }

            $email = $doctor->email ?? null;

            if (empty($email)) {
                $baseSlug = Str::slug(trim(($doctor->first_name ?? '') . ' ' . ($doctor->last_name ?? ''))) ?: 'doctor-' . $doctor->id;
                $email = $baseSlug . '+' . $doctor->id . '@swiftclinic.ng';
            }

            $existingUser = User::where('email', $email)->first();

            if ($existingUser) {
                if ($hasRoleColumn && $existingUser->role !== 'doctor') {
                    $existingUser->update(['role' => 'doctor']);
                }

                if ($hasUserIdColumn && empty($doctor->user_id)) {
                    $doctor->update(['user_id' => $existingUser->id]);
                    $linkedCount++;
                } else {
                    $skippedCount++;
                }

                continue;
            }

            $fullName = trim(($doctor->first_name ?? '') . ' ' . ($doctor->last_name ?? ''));
            $name = $fullName !== '' ? 'Dr. ' . $fullName : ($doctor->name ?? 'Doctor #' . $doctor->id);
            $plainPassword = $customPassword ?: Str::password(12);

            $userData = [
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($plainPassword),
            ];

            if ($hasRoleColumn) {
                $userData['role'] = 'doctor';
            }

            if ($hasEmailVerifiedAt) {
                $userData['email_verified_at'] = now();
            }

            $user = User::create($userData);

            if ($hasUserIdColumn) {
                $doctor->update(['user_id' => $user->id]);
            }

            $createdCount++;
            $generatedAccounts[] = [
                'Doctor' => $name,
                'Email' => $email,
                'Temporary Password' => $plainPassword,
            ];
        }

        $this->info("Users created: {$createdCount} | Existing linked: {$linkedCount} | Already set/skipped: {$skippedCount}");

        if (! empty($generatedAccounts)) {
            $this->table(['Doctor', 'Email', 'Temporary Password'], $generatedAccounts);
            $this->warn('Save or share these temporary passwords securely—they are hashed in the database.');
        }

        return self::SUCCESS;
    }
}