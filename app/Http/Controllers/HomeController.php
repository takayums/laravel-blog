<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /*
    * index
    */
    public function index()
    {
        $posts = Post::latest()->paginate(5);
        return view('home', compact('posts'));
    }
}
