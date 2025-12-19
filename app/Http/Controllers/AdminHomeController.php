<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminHomeController extends Controller
{
    public function index()
    {
        // $user = Auth::user();
        // $users = User::all();
        
        return view('admin.home.index');
    }
}
