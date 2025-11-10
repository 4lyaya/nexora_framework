<?php

namespace Nexora\Core;

interface Middleware
{
    public function handle(Request $request, callable $next);
}
