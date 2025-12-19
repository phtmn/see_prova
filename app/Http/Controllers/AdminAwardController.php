<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Award;

class AdminAwardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $data = Award::all();

        return view('admin.awards.index', compact('data', 'user'));
    }
    
}
