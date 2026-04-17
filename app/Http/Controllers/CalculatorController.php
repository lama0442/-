<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function sum($num1, $num2)
    {
        $result = $num1 + $num2;

        return "نتيجة الجمع هي: " . $result;
    }
} //

