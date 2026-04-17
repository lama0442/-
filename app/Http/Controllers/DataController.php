<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataController extends Controller
{
    public function sendData()
    {
        return view('data', [
            'name' => 'Saad',
            'age'  => 22,
            'city' => 'Jeddah'
        ]);
    }
}