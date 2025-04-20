<?php

namespace App\Http\Controllers;

use App\Models\Guardian;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GuardiansController extends Controller
{
    /**
     * Store a newly created guardian in storage.
     */
    public function store(Request $request, string $studentUuid)
    {
        $company = Auth::user()->company;
        
        $student = Student::where('uuid', $studentUuid)
            ->where('company_id', $company->id)
            ->firstOrFail();
        
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'street' => 'nullable|string',
            'zipcode' => 'nullable|string',
            'city' => 'nullable|string',
            'countryCode' => 'nullable|string|size:2',
        ]);
        
        $guardian = new Guardian();
        $guardian->uuid = Str::uuid();
        $guardian->company_id = $company->id;
        $guardian->student_id = $student->id;
        $guardian->name = $validated['name'];
        $guardian->email = $validated['email'] ?? null;
        $guardian->phone = $validated['phone'] ?? null;
        $guardian->street = $validated['street'] ?? null;
        $guardian->zipcode = $validated['zipcode'] ?? null;
        $guardian->city = $validated['city'] ?? null;
        $guardian->countryCode = $validated['countryCode'] ?? 'DE';
        $guardian->save();
        
        return redirect()->route('students.show', $studentUuid)
            ->with('success', 'Guardian added successfully.');
    }
    
    /**
     * Remove the specified guardian from storage.
     */
    public function destroy(string $studentUuid, string $guardianUuid)
    {
        $company = Auth::user()->company;
        
        $student = Student::where('uuid', $studentUuid)
            ->where('company_id', $company->id)
            ->firstOrFail();
        
        $guardian = Guardian::where('uuid', $guardianUuid)
            ->where('student_id', $student->id)
            ->where('company_id', $company->id)
            ->firstOrFail();
        
        $guardian->delete();
        
        return redirect()->route('students.show', $studentUuid)
            ->with('success', 'Guardian deleted successfully.');
    }
    
    /**
     * Update the specified guardian in storage.
     */
    public function update(Request $request, string $studentUuid, string $guardianUuid)
    {
        $company = Auth::user()->company;
        
        $student = Student::where('uuid', $studentUuid)
            ->where('company_id', $company->id)
            ->firstOrFail();
        
        $guardian = Guardian::where('uuid', $guardianUuid)
            ->where('student_id', $student->id)
            ->where('company_id', $company->id)
            ->firstOrFail();
        
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'street' => 'nullable|string',
            'zipcode' => 'nullable|string',
            'city' => 'nullable|string',
            'countryCode' => 'nullable|string|size:2',
        ]);
        
        $guardian->name = $validated['name'];
        $guardian->email = $validated['email'] ?? null;
        $guardian->phone = $validated['phone'] ?? null;
        $guardian->street = $validated['street'] ?? null;
        $guardian->zipcode = $validated['zipcode'] ?? null;
        $guardian->city = $validated['city'] ?? null;
        $guardian->countryCode = $validated['countryCode'] ?? 'DE';
        $guardian->save();
        
        return redirect()->route('students.show', $studentUuid)
            ->with('success', 'Guardian updated successfully.');
    }
}
