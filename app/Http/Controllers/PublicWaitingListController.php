<?php

namespace App\Http\Controllers;

use App\Models\CompanySettings;
use App\Models\WaitingListEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;

class PublicWaitingListController extends Controller
{
    /**
     * Display the public waiting list form.
     */
    public function show($slug)
    {
        $settings = CompanySettings::where('waitinglist_slug', $slug)->firstOrFail();
        
        if (!$settings->waitinglist_active) {
            abort(404);
        }
        
        $company = $settings->company;
        
        return view('waiting-list.public', [
            'company' => $company,
            'offerings' => $settings->waitinglist_offerings ?? [],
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
        
        $offerings = $settings->waitinglist_offerings ?? [];
        
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'street' => ['nullable', 'string', 'max:255'],
            'zipcode' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:255'],
            'country_code' => ['nullable', 'string', 'size:2'],
            'teaching_lesson' => ['required', 'string', 'max:255', Rule::in($offerings)],
        ]);
        
        $validated['company_id'] = $company->id;
        
        WaitingListEntry::create($validated);
        
        return Redirect::back()->with('status', 'waiting-list-entry-created');
    }
}
