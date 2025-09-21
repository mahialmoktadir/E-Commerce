<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
{
    $totalProducts = Product::count();
    $totalUsers = User::count();

    return view('admin.home', compact('totalProducts', 'totalUsers'));
}
}

