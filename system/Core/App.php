<?php

namespace Nexora\Core;

use Nexora\Core\Config;

class App
{
    public function run()
    {
        require __DIR__ . '/../../routes/web.php';
        Config::load(__DIR__ . '/../../.env');
        Router::dispatch();
    }
}
