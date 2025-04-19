<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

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
        
        $attendanceRecords = $student->attendances()
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();
        
        $hours = [];
        for ($i = 0; $i < 24; $i++) {
            $hours[$i] = sprintf('%02d', $i);
        }
        
        $minutes = [];
        for ($i = 0; $i <= 55; $i += 5) {
            $minutes[$i] = sprintf('%02d', $i);
        }
        
        $currentHour = (int)now()->format('H');
        $currentMinute = (int)(floor(now()->format('i') / 5) * 5);
        
        return view('students.show', compact(
            'student', 
            'guardians', 
            'attendanceRecords',
            'hours',
            'minutes',
            'currentHour',
            'currentMinute'
        ));
    }
    
    /**
     * Store a new attendance record for a student.
     */
    public function storeAttendance(Request $request, string $uuid)
    {
        $company = Auth::user()->company;
        
        $student = Student::where('uuid', $uuid)
            ->where('company_id', $company->id)
            ->firstOrFail();
        
        $validator = Validator::make($request->all(), [
            'date' => 'required|date',
            'hour' => 'required|integer|between:0,23',
            'minute' => 'required|integer|in:0,5,10,15,20,25,30,35,40,45,50,55',
            'status' => 'required|in:attended,excused,unexcused',
            'notes' => 'nullable|string|max:1000',
        ]);
        
        if ($validator->fails()) {
            return redirect()
                ->route('students.show', $uuid)
                ->withErrors($validator)
                ->withInput();
        }
        
        $time = sprintf('%02d:%02d:00', $request->hour, $request->minute);
        
        StudentAttendance::create([
            'student_id' => $student->id,
            'date' => $request->date,
            'time' => $time,
            'status' => $request->status,
            'notes' => $request->notes,
        ]);
        
        return redirect()
            ->route('students.show', $uuid)
            ->with('success', 'Attendance record created successfully.');
    }
}
