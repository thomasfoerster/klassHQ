<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class StudentsController extends Controller
{
    /**
     * Display a listing of the students for the authenticated user's company.
     */
    public function index()
    {
        $company = Auth::user()->company;

        $students = Student::where('company_id', $company->id)->get()->sortBy('name');

        return view('students.index', compact('students'));
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(Request $request)
    {
        $company = Auth::user()->company;

        $validated = $request->validate([
            'name' => 'required|string|min:3',
            'email' => 'required|email|unique:students,email',
            'phone' => 'nullable|string',
            'street' => 'nullable|string',
            'zipcode' => 'nullable|string',
            'city' => 'nullable|string',
            'countryCode' => 'nullable|string|size:2',
        ]);

        $student = new Student();
        $student->uuid = \Illuminate\Support\Str::uuid();
        $student->company_id = $company->id;
        $student->name = $validated['name'];
        $student->email = $validated['email'];
        $student->phone = $validated['phone'] ?? null;
        $student->street = $validated['street'] ?? null;
        $student->zipcode = $validated['zipcode'] ?? null;
        $student->city = $validated['city'] ?? null;
        $student->countryCode = $validated['countryCode'] ?? 'DE';
        $student->save();

        return redirect()->route('students')
            ->with('success', 'Student created successfully.');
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

        $guardians = $student->guardians->sortBy('name');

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

        $lendings = $student->lendings()
            ->with('inventory')
            ->orderBy('created_at', 'desc')
            ->get();

        $teachingAgreements = $student->teachingAgreements()
            ->orderBy('end_date', 'desc')
            ->get();

        $weekdays = [
            0 => 'Sunday',
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
        ];

        $intervals = [
            'weekly' => 'Weekly',
            'biweekly' => 'Every 2 Weeks',
            'monthly' => 'Every 4 Weeks',
        ];

        $durations = [15, 30, 45, 60, 90, 120];

        return view('students.show', compact(
            'company',
            'student',
            'guardians',
            'attendanceRecords',
            'hours',
            'minutes',
            'currentHour',
            'currentMinute',
            'lendings',
            'teachingAgreements',
            'weekdays',
            'intervals',
            'durations'
        ));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, string $uuid)
    {
        $company = Auth::user()->company;

        $student = Student::where('uuid', $uuid)
            ->where('company_id', $company->id)
            ->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|min:3',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'nullable|string',
            'street' => 'nullable|string',
            'zipcode' => 'nullable|string',
            'city' => 'nullable|string',
            'countryCode' => 'nullable|string|size:2',
        ]);

        $student->name = $validated['name'];
        $student->email = $validated['email'];
        $student->phone = $validated['phone'] ?? null;
        $student->street = $validated['street'] ?? null;
        $student->zipcode = $validated['zipcode'] ?? null;
        $student->city = $validated['city'] ?? null;
        $student->countryCode = $validated['countryCode'] ?? 'DE';
        $student->save();

        return redirect()->route('students.show', $student->uuid)
            ->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(string $uuid)
    {
        $company = Auth::user()->company;

        $student = Student::where('uuid', $uuid)
            ->where('company_id', $company->id)
            ->firstOrFail();

        $student->guardians()->delete();
        $student->attendances()->delete();

        $student->delete();

        return redirect()->route('students')
            ->with('success', 'Student and all related data deleted successfully.');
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

        if ($student->company_id !== $company->id) {
            abort(403, 'Unauthorized action.');
        }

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

        $studentAttendance = new StudentAttendance();
        $studentAttendance->uuid = (string) Str::uuid();
        $studentAttendance->company_id = $company->id;
        $studentAttendance->student_id = $student->id;
        $studentAttendance->date = $request->date;
        $studentAttendance->time = $time;
        $studentAttendance->status = $request->status;
        $studentAttendance->notes = $request->notes;
        $studentAttendance->save();

        return redirect()
            ->route('students.show', $uuid)
            ->with('success', 'Attendance record created successfully.');
    }
}
