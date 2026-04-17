<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{public function showData()
{
    $name = "Lama";
    $age = 24;

    return view('page')
        ->with('name', $name)
        ->with('age', $age);
}
}