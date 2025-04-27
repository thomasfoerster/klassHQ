<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanySettings;
use App\Models\Student;
use App\Models\WaitingListEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\URL;

class WaitingListController extends Controller
{
    /**
     * Display the waiting list view.
     */
    public function index()
    {
        $company = Auth::user()->company;
        $settings = $company->settings;
        
        if (!$settings) {
            $settings = $company->settings()->create([
                'waitinglist_active' => false,
                'waitinglist_slug' => strtolower(str_replace(' ', '-', $company->name)) . '-' . uniqid(),
            ]);
        }
        
        $publicUrl = URL::to('/public-waiting-list/' . $settings->waitinglist_slug);
        $entries = $company->waitingListEntries()->orderBy('created_at', 'desc')->get();
        
        return view('waiting-list.index', [
            'company' => $company,
            'settings' => $settings,
            'publicUrl' => $publicUrl,
            'entries' => $entries,
        ]);
    }
    
    /**
     * Display the specified waiting list entry.
     */
    public function show(WaitingListEntry $waitingListEntry)
    {
        if ($waitingListEntry->company_id !== Auth::user()->company->id) {
            abort(403);
        }
        
        return view('waiting-list.show', [
            'entry' => $waitingListEntry,
        ]);
    }
    
    /**
     * Delete the specified waiting list entry.
     */
    public function destroy(WaitingListEntry $waitingListEntry)
    {
        if ($waitingListEntry->company_id !== Auth::user()->company->id) {
            abort(403);
        }
        
        $waitingListEntry->delete();
        
        return Redirect::route('waiting-list')->with('status', 'waiting-list-entry-deleted');
    }
    
    /**
     * Create a student from the waiting list entry.
     */
    public function createStudent(WaitingListEntry $waitingListEntry)
    {
        if ($waitingListEntry->company_id !== Auth::user()->company->id) {
            abort(403);
        }
        
        $student = Student::create([
            'company_id' => $waitingListEntry->company_id,
            'name' => $waitingListEntry->name,
            'email' => $waitingListEntry->email,
            'phone' => $waitingListEntry->phone,
            'street' => $waitingListEntry->street,
            'zipcode' => $waitingListEntry->zipcode,
            'city' => $waitingListEntry->city,
            'country_code' => $waitingListEntry->country_code,
        ]);
        
        $waitingListEntry->delete();
        
        return Redirect::route('students.show', $student->uuid)->with('status', 'student-created-from-waiting-list');
    }
}
