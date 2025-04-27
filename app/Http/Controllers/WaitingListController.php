<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanySettings;
use App\Models\WaitingListEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        
        $publicUrl = URL::to('/waiting-list/' . $settings->waitinglist_slug);
        $entries = $company->waitingListEntries()->orderBy('created_at', 'desc')->get();
        
        return view('waiting-list.index', [
            'company' => $company,
            'settings' => $settings,
            'publicUrl' => $publicUrl,
            'entries' => $entries,
        ]);
    }
}
