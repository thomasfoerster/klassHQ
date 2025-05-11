<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Company Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <section>
                        <header>
                            <h2 class="text-lg font-medium text-gray-900">
                                {{ __('Company Information') }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-600">
                                {{ __("Update your company's information and address.") }}
                            </p>
                        </header>

                        <form method="post" action="{{ route('company.settings.update.company') }}" class="mt-6 space-y-6">
                            @csrf
                            @method('patch')

                            <div>
                                <x-input-label for="name" :value="__('Company Name')" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $company->name)" required autofocus autocomplete="name" />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>

                            <div>
                                <x-input-label for="street" :value="__('Street')" />
                                <x-text-input id="street" name="street" type="text" class="mt-1 block w-full" :value="old('street', $company->street)" autocomplete="street" />
                                <x-input-error class="mt-2" :messages="$errors->get('street')" />
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="zipcode" :value="__('Zip Code')" />
                                    <x-text-input id="zipcode" name="zipcode" type="text" class="mt-1 block w-full" :value="old('zipcode', $company->zipcode)" autocomplete="postal-code" />
                                    <x-input-error class="mt-2" :messages="$errors->get('zipcode')" />
                                </div>

                                <div>
                                    <x-input-label for="city" :value="__('City')" />
                                    <x-text-input id="city" name="city" type="text" class="mt-1 block w-full" :value="old('city', $company->city)" autocomplete="address-level2" />
                                    <x-input-error class="mt-2" :messages="$errors->get('city')" />
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="country_code" :value="__('Country')" />
                                    <select id="country_code" name="country_code" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                        <option value="AF" {{ old('country_code', $company->country_code) === 'AF' ? 'selected' : '' }}>{{ __('Afghanistan') }}</option>
                                        <option value="AL" {{ old('country_code', $company->country_code) === 'AL' ? 'selected' : '' }}>{{ __('Albania') }}</option>
                                        <option value="DZ" {{ old('country_code', $company->country_code) === 'DZ' ? 'selected' : '' }}>{{ __('Algeria') }}</option>
                                        <option value="AD" {{ old('country_code', $company->country_code) === 'AD' ? 'selected' : '' }}>{{ __('Andorra') }}</option>
                                        <option value="AR" {{ old('country_code', $company->country_code) === 'AR' ? 'selected' : '' }}>{{ __('Argentina') }}</option>
                                        <option value="AU" {{ old('country_code', $company->country_code) === 'AU' ? 'selected' : '' }}>{{ __('Australia') }}</option>
                                        <option value="AT" {{ old('country_code', $company->country_code) === 'AT' ? 'selected' : '' }}>{{ __('Austria') }}</option>
                                        <option value="BE" {{ old('country_code', $company->country_code) === 'BE' ? 'selected' : '' }}>{{ __('Belgium') }}</option>
                                        <option value="BR" {{ old('country_code', $company->country_code) === 'BR' ? 'selected' : '' }}>{{ __('Brazil') }}</option>
                                        <option value="BG" {{ old('country_code', $company->country_code) === 'BG' ? 'selected' : '' }}>{{ __('Bulgaria') }}</option>
                                        <option value="CA" {{ old('country_code', $company->country_code) === 'CA' ? 'selected' : '' }}>{{ __('Canada') }}</option>
                                        <option value="CL" {{ old('country_code', $company->country_code) === 'CL' ? 'selected' : '' }}>{{ __('Chile') }}</option>
                                        <option value="CN" {{ old('country_code', $company->country_code) === 'CN' ? 'selected' : '' }}>{{ __('China') }}</option>
                                        <option value="CO" {{ old('country_code', $company->country_code) === 'CO' ? 'selected' : '' }}>{{ __('Colombia') }}</option>
                                        <option value="HR" {{ old('country_code', $company->country_code) === 'HR' ? 'selected' : '' }}>{{ __('Croatia') }}</option>
                                        <option value="CY" {{ old('country_code', $company->country_code) === 'CY' ? 'selected' : '' }}>{{ __('Cyprus') }}</option>
                                        <option value="CZ" {{ old('country_code', $company->country_code) === 'CZ' ? 'selected' : '' }}>{{ __('Czech Republic') }}</option>
                                        <option value="DK" {{ old('country_code', $company->country_code) === 'DK' ? 'selected' : '' }}>{{ __('Denmark') }}</option>
                                        <option value="EG" {{ old('country_code', $company->country_code) === 'EG' ? 'selected' : '' }}>{{ __('Egypt') }}</option>
                                        <option value="EE" {{ old('country_code', $company->country_code) === 'EE' ? 'selected' : '' }}>{{ __('Estonia') }}</option>
                                        <option value="FI" {{ old('country_code', $company->country_code) === 'FI' ? 'selected' : '' }}>{{ __('Finland') }}</option>
                                        <option value="FR" {{ old('country_code', $company->country_code) === 'FR' ? 'selected' : '' }}>{{ __('France') }}</option>
                                        <option value="DE" {{ old('country_code', $company->country_code) === 'DE' ? 'selected' : '' }}>{{ __('Germany') }}</option>
                                        <option value="GR" {{ old('country_code', $company->country_code) === 'GR' ? 'selected' : '' }}>{{ __('Greece') }}</option>
                                        <option value="HK" {{ old('country_code', $company->country_code) === 'HK' ? 'selected' : '' }}>{{ __('Hong Kong') }}</option>
                                        <option value="HU" {{ old('country_code', $company->country_code) === 'HU' ? 'selected' : '' }}>{{ __('Hungary') }}</option>
                                        <option value="IS" {{ old('country_code', $company->country_code) === 'IS' ? 'selected' : '' }}>{{ __('Iceland') }}</option>
                                        <option value="IN" {{ old('country_code', $company->country_code) === 'IN' ? 'selected' : '' }}>{{ __('India') }}</option>
                                        <option value="ID" {{ old('country_code', $company->country_code) === 'ID' ? 'selected' : '' }}>{{ __('Indonesia') }}</option>
                                        <option value="IE" {{ old('country_code', $company->country_code) === 'IE' ? 'selected' : '' }}>{{ __('Ireland') }}</option>
                                        <option value="IL" {{ old('country_code', $company->country_code) === 'IL' ? 'selected' : '' }}>{{ __('Israel') }}</option>
                                        <option value="IT" {{ old('country_code', $company->country_code) === 'IT' ? 'selected' : '' }}>{{ __('Italy') }}</option>
                                        <option value="JP" {{ old('country_code', $company->country_code) === 'JP' ? 'selected' : '' }}>{{ __('Japan') }}</option>
                                        <option value="LV" {{ old('country_code', $company->country_code) === 'LV' ? 'selected' : '' }}>{{ __('Latvia') }}</option>
                                        <option value="LI" {{ old('country_code', $company->country_code) === 'LI' ? 'selected' : '' }}>{{ __('Liechtenstein') }}</option>
                                        <option value="LT" {{ old('country_code', $company->country_code) === 'LT' ? 'selected' : '' }}>{{ __('Lithuania') }}</option>
                                        <option value="LU" {{ old('country_code', $company->country_code) === 'LU' ? 'selected' : '' }}>{{ __('Luxembourg') }}</option>
                                        <option value="MY" {{ old('country_code', $company->country_code) === 'MY' ? 'selected' : '' }}>{{ __('Malaysia') }}</option>
                                        <option value="MT" {{ old('country_code', $company->country_code) === 'MT' ? 'selected' : '' }}>{{ __('Malta') }}</option>
                                        <option value="MX" {{ old('country_code', $company->country_code) === 'MX' ? 'selected' : '' }}>{{ __('Mexico') }}</option>
                                        <option value="MC" {{ old('country_code', $company->country_code) === 'MC' ? 'selected' : '' }}>{{ __('Monaco') }}</option>
                                        <option value="NL" {{ old('country_code', $company->country_code) === 'NL' ? 'selected' : '' }}>{{ __('Netherlands') }}</option>
                                        <option value="NZ" {{ old('country_code', $company->country_code) === 'NZ' ? 'selected' : '' }}>{{ __('New Zealand') }}</option>
                                        <option value="NO" {{ old('country_code', $company->country_code) === 'NO' ? 'selected' : '' }}>{{ __('Norway') }}</option>
                                        <option value="PL" {{ old('country_code', $company->country_code) === 'PL' ? 'selected' : '' }}>{{ __('Poland') }}</option>
                                        <option value="PT" {{ old('country_code', $company->country_code) === 'PT' ? 'selected' : '' }}>{{ __('Portugal') }}</option>
                                        <option value="RO" {{ old('country_code', $company->country_code) === 'RO' ? 'selected' : '' }}>{{ __('Romania') }}</option>
                                        <option value="RU" {{ old('country_code', $company->country_code) === 'RU' ? 'selected' : '' }}>{{ __('Russia') }}</option>
                                        <option value="SA" {{ old('country_code', $company->country_code) === 'SA' ? 'selected' : '' }}>{{ __('Saudi Arabia') }}</option>
                                        <option value="SG" {{ old('country_code', $company->country_code) === 'SG' ? 'selected' : '' }}>{{ __('Singapore') }}</option>
                                        <option value="SK" {{ old('country_code', $company->country_code) === 'SK' ? 'selected' : '' }}>{{ __('Slovakia') }}</option>
                                        <option value="SI" {{ old('country_code', $company->country_code) === 'SI' ? 'selected' : '' }}>{{ __('Slovenia') }}</option>
                                        <option value="ZA" {{ old('country_code', $company->country_code) === 'ZA' ? 'selected' : '' }}>{{ __('South Africa') }}</option>
                                        <option value="KR" {{ old('country_code', $company->country_code) === 'KR' ? 'selected' : '' }}>{{ __('South Korea') }}</option>
                                        <option value="ES" {{ old('country_code', $company->country_code) === 'ES' ? 'selected' : '' }}>{{ __('Spain') }}</option>
                                        <option value="SE" {{ old('country_code', $company->country_code) === 'SE' ? 'selected' : '' }}>{{ __('Sweden') }}</option>
                                        <option value="CH" {{ old('country_code', $company->country_code) === 'CH' ? 'selected' : '' }}>{{ __('Switzerland') }}</option>
                                        <option value="TW" {{ old('country_code', $company->country_code) === 'TW' ? 'selected' : '' }}>{{ __('Taiwan') }}</option>
                                        <option value="TH" {{ old('country_code', $company->country_code) === 'TH' ? 'selected' : '' }}>{{ __('Thailand') }}</option>
                                        <option value="TR" {{ old('country_code', $company->country_code) === 'TR' ? 'selected' : '' }}>{{ __('Turkey') }}</option>
                                        <option value="UA" {{ old('country_code', $company->country_code) === 'UA' ? 'selected' : '' }}>{{ __('Ukraine') }}</option>
                                        <option value="AE" {{ old('country_code', $company->country_code) === 'AE' ? 'selected' : '' }}>{{ __('United Arab Emirates') }}</option>
                                        <option value="GB" {{ old('country_code', $company->country_code) === 'GB' ? 'selected' : '' }}>{{ __('United Kingdom') }}</option>
                                        <option value="US" {{ old('country_code', $company->country_code) === 'US' ? 'selected' : '' }}>{{ __('United States') }}</option>
                                        <option value="VN" {{ old('country_code', $company->country_code) === 'VN' ? 'selected' : '' }}>{{ __('Vietnam') }}</option>
                                    </select>
                                    <x-input-error class="mt-2" :messages="$errors->get('country_code')" />
                                </div>

                                <div>
                                    <x-input-label for="vat_id" :value="__('VAT ID')" />
                                    <x-text-input id="vat_id" name="vat_id" type="text" class="mt-1 block w-full" :value="old('vat_id', $company->vat_id)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('vat_id')" />
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button>{{ __('Save') }}</x-primary-button>

                                @if (session('status') === 'company-address-updated')
                                    <p
                                        x-data="{ show: true }"
                                        x-show="show"
                                        x-transition
                                        x-init="setTimeout(() => show = false, 2000)"
                                        class="text-sm text-green-600"
                                    >{{ __('Saved.') }}</p>
                                @endif
                            </div>
                        </form>
                    </section>
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-4xl">
                    <section>
                        <header>
                            <h2 class="text-lg font-medium text-gray-900">
                                {{ __('Waitinglist Settings') }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-600">
                                {{ __("Configure your company's waitinglist settings.") }}
                            </p>
                        </header>

                        <form method="post" action="{{ route('company.settings.update.waitinglist') }}" class="mt-6 space-y-6">
                            @csrf
                            @method('patch')

                            <div>
                                <x-input-label for="waitinglist_active" :value="__('Enable Waitinglist')" />
                                <select id="waitinglist_active" name="waitinglist_active" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="0" {{ old('waitinglist_active', $settings->waitinglist_active) ? '' : 'selected' }}>{{ __('No') }}</option>
                                    <option value="1" {{ old('waitinglist_active', $settings->waitinglist_active) ? 'selected' : '' }}>{{ __('Yes') }}</option>
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('waitinglist_active')" />
                            </div>

                            <div>
                                <x-input-label for="waitinglist_slug" :value="__('Waitinglist URL Slug')" />
                                <div class="flex mt-1">
                                    <span class="inline-flex items-center px-3 text-sm text-gray-500 bg-gray-100 border border-r-0 border-gray-300 rounded-l-md w-full">
                                        {{ request()->getSchemeAndHttpHost() }}/public-waiting-list/
                                    </span>
                                    <x-text-input id="waitinglist_slug" name="waitinglist_slug" type="text" class="rounded-none rounded-r-md block w-full" :value="old('waitinglist_slug', $settings->waitinglist_slug)" required />
                                </div>
                                <p class="mt-1 text-sm text-gray-500">
                                    {{ __('This will be the URL where your waitinglist can be accessed publicly.') }}
                                    <a href="{{ request()->getSchemeAndHttpHost() }}/public-waiting-list/{{ $settings->waitinglist_slug }}" class="text-blue-500 hover:text-blue-600" target="_blank">{{ __('Preview here') }}</a>
                                </p>
                                <x-input-error class="mt-2" :messages="$errors->get('waitinglist_slug')" />
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button>{{ __('Save') }}</x-primary-button>

                                @if (session('status') === 'waitinglist-settings-updated')
                                    <p
                                        x-data="{ show: true }"
                                        x-show="show"
                                        x-transition
                                        x-init="setTimeout(() => show = false, 2000)"
                                        class="text-sm text-green-600"
                                    >{{ __('Saved.') }}</p>
                                @endif
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
