<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Student;
use App\Models\StudentInventoryLending;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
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
     * Store a newly created inventory item in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
        ]);

        $company = Auth::user()->company;

        $inventory = new Inventory();
        $inventory->uuid = Str::uuid();
        $inventory->company_id = $company->id;
        $inventory->name = $validated['name'];
        $inventory->description = $validated['description'] ?? null;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store($company->id, 'inventory');
            $inventory->image = $path;
        }

        $inventory->save();

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory item created successfully.');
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
     * Update the specified inventory in storage.
     */
    public function update(Request $request, string $uuid)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
            'remove_image' => 'nullable|boolean',
        ]);

        $company = Auth::user()->company;

        $inventory = Inventory::where('uuid', $uuid)
            ->where('company_id', $company->id)
            ->firstOrFail();

        $inventory->name = $validated['name'];
        $inventory->description = $validated['description'] ?? null;

        // Remove image if requested
        if ($request->has('remove_image') && $request->remove_image) {
            if ($inventory->image) {
                Storage::disk('inventory')->delete($inventory->image);
                $inventory->image = null;
            }
        }

        // Upload new image
        if ($request->hasFile('image')) {
            // Delete old image
            if ($inventory->image) {
                Storage::disk('inventory')->delete($inventory->image);
            }
            $path = $request->file('image')->store($company->id, 'inventory');
            $inventory->image = $path;
        }

        $inventory->save();

        return redirect()->route('inventory.show', $inventory->uuid)
            ->with('success', 'Inventory item updated successfully.');
    }

    /**
     * Serve the inventory image (protected).
     */
    public function image(string $uuid)
    {
        $company = Auth::user()->company;

        $inventory = Inventory::where('uuid', $uuid)
            ->where('company_id', $company->id)
            ->firstOrFail();

        if (!$inventory->image || !Storage::disk('inventory')->exists($inventory->image)) {
            abort(404);
        }

        // For local disk, serve file directly
        // For cloud storage, generate temporary URL or stream
        $disk = Storage::disk('inventory');
        
        if (config('filesystems.disks.inventory.driver') === 'local') {
            return response()->file($disk->path($inventory->image));
        }
        
        // For S3/cloud: stream the file
        return response()->stream(function () use ($disk, $inventory) {
            echo $disk->get($inventory->image);
        }, 200, [
            'Content-Type' => $disk->mimeType($inventory->image),
            'Content-Disposition' => 'inline; filename="' . basename($inventory->image) . '"',
        ]);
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

        $company = Auth::user()->company;

        $lending = new StudentInventoryLending();
        $lending->uuid = Str::uuid();
        $lending->company_id = $company->id;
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

    /**
     * Mark a lending as returned.
     */
    public function returnLending(Request $request, string $uuid)
    {
        $validated = $request->validate([
            'return_comment' => 'nullable|string|max:1000',
        ]);

        $company = Auth::user()->company;

        $lending = StudentInventoryLending::where('uuid', $uuid)
            ->where('company_id', $company->id)
            ->where('status', 'active')
            ->firstOrFail();

        $lending->return_date = now()->toDateString();
        $lending->return_comment = $validated['return_comment'] ?? null;
        $lending->status = 'completed';
        $lending->save();

        // Determine where to redirect based on referrer
        $referer = $request->headers->get('referer');
        if ($referer && str_contains($referer, '/students/')) {
            return redirect()->back()->with('success', __('inventory.return_success'));
        }

        return redirect()->route('inventory.show', $lending->inventory->uuid)
            ->with('success', __('inventory.return_success'));
    }

    /**
     * Remove the specified inventory item from storage.
     */
    public function destroy(string $uuid)
    {
        $company = Auth::user()->company;

        $inventory = Inventory::where('uuid', $uuid)
            ->where('company_id', $company->id)
            ->firstOrFail();

        // Delete image if exists
        if ($inventory->image) {
            Storage::disk('inventory')->delete($inventory->image);
        }

        $inventory->lendings()->delete();

        $inventory->delete();

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory item deleted successfully.');
    }
}
