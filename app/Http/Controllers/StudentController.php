<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function showName() {
        $name = "Rahul"; 
         return view('student_view', ['studentName' => $name]);
        //return view('student_view', compact('name'));
    }
}