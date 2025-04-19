<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Student;
use App\Models\StudentInventoryLending;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class InventoryController extends Controller
{
    /**
     * Display a listing of the inventory.
     */
    public function index()
    {
        $company = Auth::user()->company;
        $inventories = Inventory::where('company_id', $company->id)->orderBy('name')->get();
        
        return view('inventory.index', compact('inventories'));
    }

    /**
     * Display the specified inventory.
     */
    public function show(string $uuid)
    {
        $company = Auth::user()->company;
        
        $inventory = Inventory::where('uuid', $uuid)
            ->where('company_id', $company->id)
            ->firstOrFail();
            
        $lendings = $inventory->lendings()
            ->with('student')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('inventory.show', compact('inventory', 'lendings'));
    }

    /**
     * Show the form for creating a new lending.
     */
    public function createLending(Request $request, string $inventoryUuid = null, string $studentUuid = null)
    {
        $company = Auth::user()->company;
        
        $inventory = null;
        if ($inventoryUuid) {
            $inventory = Inventory::where('uuid', $inventoryUuid)
                ->where('company_id', $company->id)
                ->firstOrFail();
        }
        
        $student = null;
        if ($studentUuid) {
            $student = Student::where('uuid', $studentUuid)
                ->where('company_id', $company->id)
                ->firstOrFail();
        }
        
        $inventories = Inventory::where('company_id', $company->id)->orderBy('name')->get();
        $students = Student::where('company_id', $company->id)->orderBy('name')->get();
        
        return view('lendings.create', compact('inventories', 'students', 'inventory', 'student'));
    }

    /**
     * Store a newly created lending in storage.
     */
    public function storeLending(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'inventory_id' => 'required|exists:inventories,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $lending = new StudentInventoryLending();
        $lending->student_id = $validated['student_id'];
        $lending->inventory_id = $validated['inventory_id'];
        $lending->start_date = $validated['start_date'];
        $lending->end_date = $validated['end_date'];
        $lending->status = 'active';
        $lending->save();

        $student = Student::find($validated['student_id']);
        $inventory = Inventory::find($validated['inventory_id']);

        if ($request->has('redirect_to') && $request->redirect_to === 'student') {
            return redirect()->route('students.show', $student->uuid)
                ->with('success', 'Lending created successfully.');
        }

        return redirect()->route('inventory.show', $inventory->uuid)
            ->with('success', 'Lending created successfully.');
    }
}
