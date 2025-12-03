<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class FixUserPasswords extends Command
{
    protected $signature = 'users:fix-passwords';
    protected $description = 'Perbaiki semua password user agar menggunakan Bcrypt';

    public function handle()
    {
        $this->info("Mulai memeriksa password user...");

        $count = 0;

        User::chunk(50, function ($users) use (&$count) {
            foreach ($users as $user) {
                if (!str_starts_with($user->password, '$2y$')) {
                    $user->password = Hash::make($user->password);
                    $user->save();
                    $count++;
                    $this->line("Password user '{$user->name}' diperbarui.");
                }
            }
        });

        $this->info("Selesai! Total {$count} password user diperbarui menjadi Bcrypt.");
        return 0;
    }
}