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
    
    /**
     * Display the specified student.
     */
    public function show(string $uuid)
    {
        $company = Auth::user()->company;
        
        $student = Student::where('uuid', $uuid)
            ->where('company_id', $company->id)
            ->firstOrFail();
            
        $guardians = $student->guardians;
        
        $attendanceRecords = [
            [
                'date' => now()->subDays(7)->format('Y-m-d'),
                'time' => '14:00',
                'status' => 'attended',
                'notes' => 'Good progress'
            ],
            [
                'date' => now()->subDays(14)->format('Y-m-d'),
                'time' => '14:00',
                'status' => 'attended',
                'notes' => 'Completed homework'
            ],
            [
                'date' => now()->subDays(21)->format('Y-m-d'),
                'time' => '14:00',
                'status' => 'unexcused',
                'notes' => 'No notification received'
            ]
        ];
        
        return view('students.show', compact('student', 'guardians', 'attendanceRecords'));
    }
}
