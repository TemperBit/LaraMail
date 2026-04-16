<?php

namespace TemperBit\LaraMail;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use TemperBit\LaraMail\Commands\LaraMailCommand;

class LaraMailServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('laramail')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_laramail_table')
            ->hasCommand(LaraMailCommand::class);
    }
}
