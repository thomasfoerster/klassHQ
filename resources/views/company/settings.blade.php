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

                        <form method="post" action="{{ route('company.settings.update') }}" class="mt-6 space-y-6">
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
                                        <option value="DE" {{ old('country_code', $company->country_code) === 'DE' ? 'selected' : '' }}>Deutschland</option>
                                        <option value="AT" {{ old('country_code', $company->country_code) === 'AT' ? 'selected' : '' }}>Österreich</option>
                                        <option value="CH" {{ old('country_code', $company->country_code) === 'CH' ? 'selected' : '' }}>Schweiz</option>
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

                                @if (session('status') === 'company-updated')
                                    <p
                                        x-data="{ show: true }"
                                        x-show="show"
                                        x-transition
                                        x-init="setTimeout(() => show = false, 2000)"
                                        class="text-sm text-gray-600"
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
