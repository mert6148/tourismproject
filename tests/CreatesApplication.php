<?php

namespace Tests;

use Illuminate\Foundation\Application;

trait CreatesApplication
{
    public function createApplication(): Application
    {
        require_once __DIR__.'/../src/lib/app.php';

        return \TourismProject\Testing\ApplicationBootstrap::create();
    }
}
