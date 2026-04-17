<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\School;
use App\Http\Controllers\Student;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\InfoController;


Route::get('/', function () {
return view('welcome');});

Route::get('/students', [School::class, 'Student_Get']);

Route::get('/student/{name}', [Student::class, 'GetName']);

Route::post('/students/data', [Student::class, 'Students_data'])->name('student.data');

Route::get('/form', function () {return view('student_form');  });

Route::get('/sum/{num1}/{num2}', [CalculatorController::class, 'sum']);

Route::get('/calculator', function () {  return view('calculator'); });

Route::get('/page', [PageController::class, 'showData']);

Route::get('/data', [DataController::class, 'sendData']);


Route::get('/info', [InfoController::class, 'showInfo']);