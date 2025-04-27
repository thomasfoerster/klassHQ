<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class CompanySettingsController extends Controller
{
    /**
     * Display the company settings form.
     */
    public function edit()
    {
        return view('company.settings', [
            'company' => Auth::user()->company,
        ]);
    }

    /**
     * Update the company settings.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $company = $user->company;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'street' => ['nullable', 'string', 'max:255'],
            'zipcode' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:255'],
            'country_code' => ['nullable', 'string', 'size:2'],
            'vat_id' => ['nullable', 'string', 'max:30'],
        ]);

        $company->fill($validated);
        $company->save();

        return Redirect::route('company.settings')->with('status', 'company-updated');
    }
}
