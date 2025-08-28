<?php

namespace App\Http\Controllers;

use App\RMVC\Route\Route;
use App\RMVC\View\View;

class PostController extends Controller
{
    public function index(): string
    {
        return View::view('posts.form');
    }

    public function show($post): string
    {
        return View::view('posts.show', ['post' => $post]);
    }

    public function two($post, $name)
    {
        return 'Мне '.$post.' лет. Меня зовут: '.$name;
    }

    public function store()
    {
        $_SESSION['name'] = $_POST['name'];
        $post = $_POST['post'];
        Route::redirect('posts/'.$post);
    }
}
