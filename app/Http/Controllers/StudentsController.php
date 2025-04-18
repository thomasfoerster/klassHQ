<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentsController extends Controller
{
    /**
     * Display a listing of the students for the authenticated user's company.
     */
    public function index()
    {
        $company = Auth::user()->company;
        
        $students = Student::where('company_id', $company->id)->get();
        
        return view('students.index', compact('students'));
    }
}
