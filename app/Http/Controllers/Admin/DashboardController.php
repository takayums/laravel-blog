<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    // index
    public function index()
    {
        return view('admin.dashboard');
    }
}
