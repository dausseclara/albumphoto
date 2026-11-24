<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function index()
    {
        return view('index');
    }

        public function photos()
    {
        $photos = DB::select("SELECT * FROM photos");
        return view('photos', compact("photos"));
    }

}