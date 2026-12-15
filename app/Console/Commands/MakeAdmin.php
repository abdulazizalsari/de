<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class MakeAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'de:make-admin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create or promote a secure DE administrator account';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = text('Administrator name', required: true);
        $email = text('Administrator email', required: true, validate: ['email' => 'email']);
        $plainPassword = password('Password (minimum 12 characters)', required: true, validate: ['password' => 'min:12']);

        User::updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => Hash::make($plainPassword), 'is_admin' => true, 'email_verified_at' => now()],
        );

        $this->components->info('Administrator account is ready.');

        return self::SUCCESS;
    }
}
