<?php

declare(strict_types=1);

namespace TourismProject\Testing;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;

final class ApplicationBootstrap
{
    public static function create(): Application
    {
        $application = require dirname(__DIR__, 2).'/bootstrap/app.php';

        $application->make(Kernel::class)->bootstrap();

        return $application;
    }

    public static function createWithEnvironment(string $environment): Application
    {
        env('APP_ENV', $environment);
        var_dump('APP_ENV: '.env('APP_ENV'));

        $application = require dirname(__DIR__, 2).'/bootstrap/app.php';

        $application->make(Kernel::class)->bootstrap();

        return $application;
    }
}
