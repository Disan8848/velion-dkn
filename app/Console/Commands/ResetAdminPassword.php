<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ResetAdminPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:reset-password {email?} {--password=password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset admin user password or create new admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email') ?? 'admin@example.com';
        $password = $this->option('password') ?? 'password';

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->password = Hash::make($password);
            $user->role = 'admin';
            $user->save();
            
            $this->info("✅ Admin password reset successfully!");
            $this->info("Email: {$email}");
            $this->info("Password: {$password}");
        } else {
            $user = User::create([
                'name' => 'Admin User',
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'admin',
            ]);
            
            $this->info("✅ Admin user created successfully!");
            $this->info("Email: {$email}");
            $this->info("Password: {$password}");
        }

        return Command::SUCCESS;
    }
}
