<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserJTS;

class UserJTSController extends Controller
{
    //
    public function index()
    {
        $users = UserJTS::all();
        return view('users.index', compact('users'));
    }

   
}
