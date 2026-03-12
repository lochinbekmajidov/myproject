<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(){
        $students = DB::table('users')->get();
        //$student = Student::all();
        return view('students.index', compact('students'));
    }
}
