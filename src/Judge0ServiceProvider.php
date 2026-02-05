<?php

namespace Soap\Judge0;

use Soap\Judge0\Commands\Judge0Command;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class Judge0ServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('laravel-judge0')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_laravel_judge0_table')
            ->hasCommand(Judge0Command::class);
    }
}
