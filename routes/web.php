<?php

use Nexora\Core\Router;

Router::get('/', 'HomeController@index');
Router::get('/user', 'UserController@index');
