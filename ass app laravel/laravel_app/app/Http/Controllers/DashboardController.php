<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\models\Course;
use App\models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $totalcourses = course::count();
        $totalstudents = student::count();
        return view('dashboard', compact('totalcourses', 'totalstudents'));
    }
}
