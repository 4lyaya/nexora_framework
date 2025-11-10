<?php

namespace App\Controllers;

use Nexora\Core\View;

class UserController
{
    public function index($request)
    {
        View::render('user/index', [
            'title' => 'Daftar Pengguna',
            'users' => ['Akmal', 'Rizky', 'Budi']
        ]);
    }
}
