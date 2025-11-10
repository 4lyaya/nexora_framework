<?php

namespace App\Controllers;

use Nexora\Core\View;

class HomeController
{
    public function index()
    {
        View::render('home', ['message' => 'Welcome to Nexora']);
    }
}
