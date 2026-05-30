<?php

namespace App\Http\Controllers;
use App\Models\Students;


use Illuminate\Http\Request;

class StudentsController extends Controller
{
    function getStudentData(){
        $stuData = Students::all();
        return view('students',['data'=>$stuData]);
    }
} 








