<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeHabibiAdmin extends Command
{
    protected $signature = 'habibi:make-admin {email : Email address of an existing user}';
    protected $description = 'Grant HABIBI AI administrator access to an existing user';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();
        if (! $user) {
            $this->error('No user exists with that email. Register the account first.');
            return self::FAILURE;
        }

        $user->forceFill(['is_admin' => true])->save();
        $this->info('Administrator access granted to '.$user->email);

        return self::SUCCESS;
    }
}
