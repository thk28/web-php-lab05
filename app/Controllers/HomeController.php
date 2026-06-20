<?php

namespace App\Controllers;

use function view;

class HomeController
{
    public function index(): void
    {
        view('dashboard');
    }
}
