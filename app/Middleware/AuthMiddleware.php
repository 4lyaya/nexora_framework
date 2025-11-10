<?php

namespace App\Middleware;

use Nexora\Core\Middleware;
use Nexora\Core\Request;

class AuthMiddleware implements Middleware
{
    public function handle(Request $request, callable $next)
    {
        if (!isset($_SESSION['user'])) {
            echo "Unauthorized.";
            return;
        }

        $next();
    }
}
