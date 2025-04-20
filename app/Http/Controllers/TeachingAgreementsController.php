<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentTeachingAgreement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TeachingAgreementsController extends Controller
{
    /**
     * Store a newly created teaching agreement in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'interval' => 'required|in:weekly,biweekly,monthly',
            'weekday' => 'required|integer|min:0|max:6',
            'time' => 'required|date_format:H:i',
            'duration' => 'required|in:15,30,45,60,90,120',
        ]);

        $student = Student::findOrFail($validated['student_id']);

        $company = Auth::user()->company;
        if ($student->company_id !== $company->id) {
            abort(403, 'Unauthorized action.');
        }

        $agreement = new StudentTeachingAgreement();
        $agreement->uuid = (string) Str::uuid();
        $agreement->company_id = $company->id;
        $agreement->student_id = $validated['student_id'];
        $agreement->title = $validated['title'];
        $agreement->start_date = $validated['start_date'];
        $agreement->end_date = $validated['end_date'];
        $agreement->interval = $validated['interval'];
        $agreement->weekday = $validated['weekday'];
        $agreement->time = $validated['time'];
        $agreement->duration = $validated['duration'];
        $agreement->save();

        return redirect()->route('students.show', $student->uuid)
            ->with('success', 'Teaching agreement created successfully.');
    }

    /**
     * Update the specified teaching agreement in storage.
     */
    public function update(Request $request, $uuid)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'interval' => 'required|in:weekly,biweekly,monthly',
            'weekday' => 'required|integer|min:0|max:6',
            'time' => 'required|date_format:H:i',
            'duration' => 'required|in:15,30,45,60,90,120',
        ]);

        $company = Auth::user()->company;

        $agreement = StudentTeachingAgreement::where('uuid', $uuid)
            ->where('company_id', $company->id)
            ->firstOrFail();

        $student = Student::findOrFail($agreement->student_id);

        if ($agreement->company_id !== $company->id
            || $student->company_id !== $company->id) {
            abort(403, 'Unauthorized action.');
        }

        $agreement->title = $validated['title'];
        $agreement->start_date = $validated['start_date'];
        $agreement->end_date = $validated['end_date'];
        $agreement->interval = $validated['interval'];
        $agreement->weekday = $validated['weekday'];
        $agreement->time = $validated['time'];
        $agreement->duration = $validated['duration'];
        $agreement->save();

        return redirect()->route('students.show', $student->uuid)
            ->with('success', 'Teaching agreement updated successfully.');
    }

    /**
     * Remove the specified teaching agreement from storage.
     */
    public function destroy($uuid)
    {
        $company = Auth::user()->company;

        $agreement = StudentTeachingAgreement::where('uuid', $uuid)
            ->where('company_id', $company->id)
            ->firstOrFail();
        $student = Student::findOrFail($agreement->student_id);

        if ($agreement->company_id !== $company->id
            || $student->company_id !== $company->id) {
            abort(403, 'Unauthorized action.');
        }

        $agreement->delete();

        return redirect()->route('students.show', $student->uuid)
            ->with('success', 'Teaching agreement deleted successfully.');
    }
}
