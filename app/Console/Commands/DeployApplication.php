<?php

namespace App\Console\Commands;

use Database\Seeders\BootstrapAdminSeeder;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:deploy-application')]
#[Description('Run deployment tasks')]
class DeployApplication extends Command
{
    public function handle(): int
    {
        $exitCode = $this->call('migrate', ['--force' => true]);

        if ($exitCode !== self::SUCCESS) {
            return $exitCode;
        }

        if (config('admin.bootstrap.email') !== null || config('admin.bootstrap.password_hash') !== null) {
            return $this->call('db:seed', [
                '--class' => BootstrapAdminSeeder::class,
                '--force' => true,
            ]);
        }

        return self::SUCCESS;
    }
}
