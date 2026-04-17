<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InfoController extends Controller
{
    public function showInfo()
    {
        $name = "Saad";
        $age  = 22;
        $city = "Jeddah";

        return view('info', compact('name', 'age', 'city'));
    }
}