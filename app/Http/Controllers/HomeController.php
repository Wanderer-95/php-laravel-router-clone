<?php

namespace App\Http\Controllers;

use App\RMVC\View\View;

class HomeController
{
    public function index(): string
    {
        return View::view('posts.index', ['name' => 'Alexey', 'age' => 37]);
    }
}
