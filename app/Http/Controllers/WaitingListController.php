<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanySettings;
use App\Models\WaitingListEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;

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
        
        $publicUrl = URL::to('/waiting-list/' . $settings->waitinglist_slug);
        $entries = $company->waitingListEntries()->orderBy('created_at', 'desc')->get();
        
        return view('waiting-list.index', [
            'company' => $company,
            'settings' => $settings,
            'publicUrl' => $publicUrl,
            'entries' => $entries,
        ]);
    }
    
    /**
     * Display the public waiting list form.
     */
    public function publicForm($slug)
    {
        $settings = CompanySettings::where('waitinglist_slug', $slug)->firstOrFail();
        
        if (!$settings->waitinglist_active) {
            abort(404);
        }
        
        $company = $settings->company;
        
        return view('waiting-list.public', [
            'company' => $company,
        ]);
    }
    
    /**
     * Store a new waiting list entry.
     */
    public function store(Request $request, $slug)
    {
        $settings = CompanySettings::where('waitinglist_slug', $slug)->firstOrFail();
        
        if (!$settings->waitinglist_active) {
            abort(404);
        }
        
        $company = $settings->company;
        
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'street' => ['nullable', 'string', 'max:255'],
            'zipcode' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:255'],
            'country_code' => ['nullable', 'string', 'size:2'],
            'teaching_lesson' => ['required', 'string', 'max:255'],
        ]);
        
        $validated['company_id'] = $company->id;
        
        WaitingListEntry::create($validated);
        
        return Redirect::back()->with('status', 'waiting-list-entry-created');
    }
}
