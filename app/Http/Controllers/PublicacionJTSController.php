<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PublicacionJTS;

class PublicacionJTSController extends Controller
{
    //
    public function index()
    {
        $publicaciones = PublicacionJTS::all();
        return view('publicaciones.index', compact('publicaciones'));
    }
    

}
