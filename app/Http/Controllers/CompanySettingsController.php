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
        $company = Auth::user()->company;
        $settings = $company->settings;

        if (!$settings) {
            $settings = $company->settings()->create([
                'waitinglist_active' => false,
                'waitinglist_slug' => strtolower(str_replace(' ', '-', $company->name)) . '-' . uniqid(),
            ]);
        }

        return view('company.settings', [
            'company' => $company,
            'settings' => $settings,
        ]);
    }

    /**
     * Update the company information.
     */
    public function updateCompany(Request $request)
    {
        $user = Auth::user();
        $company = $user->company;

        $companyValidated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'street' => ['nullable', 'string', 'max:255'],
            'zipcode' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:255'],
            'country_code' => ['nullable', 'string', 'size:2'],
            'vat_id' => ['nullable', 'string', 'max:30'],
        ]);

        $company->fill($companyValidated);
        $company->save();

        return Redirect::route('company.settings')->with('status', 'company-address-updated');
    }

    /**
     * Update the waitinglist settings.
     */
    public function updateWaitinglist(Request $request)
    {
        $user = Auth::user();
        $company = $user->company;
        $settings = $company->settings;

        if (!$settings) {
            $settings = $company->settings()->create([
                'waitinglist_active' => false,
                'waitinglist_slug' => strtolower(str_replace(' ', '-', $company->name)) . '-' . uniqid(),
            ]);
        }

        $settingsValidated = $request->validate([
            'waitinglist_active' => ['boolean'],
            'waitinglist_offerings' => [
                'required',
                'string',
                'max:5000',
                function ($attribute, $value, $fail) {
                    $lines = collect(preg_split('/\r\n|\r|\n/', $value))
                        ->map(fn (string $line): string => trim($line))
                        ->filter();

                    if ($lines->isEmpty()) {
                        $fail(__('company.waitinglist_offerings_required'));
                    }

                    if ($lines->contains(fn (string $line): bool => mb_strlen($line) > 255)) {
                        $fail(__('company.waitinglist_offerings_too_long'));
                    }
                },
            ],
            'waitinglist_slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                function ($attribute, $value, $fail) use ($company, $settings) {
                    $exists = \App\Models\CompanySettings::where('waitinglist_slug', $value)
                        ->where('company_id', '!=', $company->id)
                        ->exists();

                    if ($exists) {
                        $fail(__('The waitinglist slug has already been taken.'));
                    }
                },
            ],
        ]);

        $settingsValidated['waitinglist_offerings'] = collect(preg_split('/\r\n|\r|\n/', $settingsValidated['waitinglist_offerings']))
            ->map(fn (string $offering): string => trim($offering))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $settings->fill($settingsValidated);
        $settings->save();

        return Redirect::route('company.settings')->with('status', 'waitinglist-settings-updated');
    }
}
