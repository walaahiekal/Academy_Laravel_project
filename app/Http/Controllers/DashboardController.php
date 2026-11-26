<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;
class DashboardController extends Controller
{
    //
        public function index()
    {
        //
        $students = Student::with('course')
            ->latest()
            ->paginate(5);
        $countStd=Student::count();
        $countCrs=Course::count();
        return view('welcome', compact('students','countCrs','countStd'));
    }
}
