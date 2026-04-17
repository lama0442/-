<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Student extends Controller
{
   
public function GetName($name)
{
    return "اسم الطالب هو: " . $name;
}

public function Students_data(Request $request)
    {
        $id = $request->id;
        $name = $request->name;
        $phone = $request->phone;

        return "رقم الطالب: $id <br> الاسم : $name <br> الهاتف: $phone";
    }

//
}
