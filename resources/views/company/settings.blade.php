<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('company.headline') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <section>
                        <header>
                            <h2 class="text-lg font-medium text-gray-900">
                                {{ __('company.info_headline') }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-600">
                                {{ __('company.info_sub') }}
                            </p>
                        </header>

                        <form method="post" action="{{ route('company.settings.update.company') }}" class="mt-6 space-y-6">
                            @csrf
                            @method('patch')

                            <div>
                                <x-input-label for="name" :value="__('company.name')" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $company->name)" required autofocus autocomplete="name" />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>

                            <div>
                                <x-input-label for="street" :value="__('company.street')" />
                                <x-text-input id="street" name="street" type="text" class="mt-1 block w-full" :value="old('street', $company->street)" autocomplete="street" />
                                <x-input-error class="mt-2" :messages="$errors->get('street')" />
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="zipcode" :value="__('company.zipcode')" />
                                    <x-text-input id="zipcode" name="zipcode" type="text" class="mt-1 block w-full" :value="old('zipcode', $company->zipcode)" autocomplete="postal-code" />
                                    <x-input-error class="mt-2" :messages="$errors->get('zipcode')" />
                                </div>

                                <div>
                                    <x-input-label for="city" :value="__('company.city')" />
                                    <x-text-input id="city" name="city" type="text" class="mt-1 block w-full" :value="old('city', $company->city)" autocomplete="address-level2" />
                                    <x-input-error class="mt-2" :messages="$errors->get('city')" />
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="country_code" :value="__('company.country')" />
                                    <x-country-select id="country_code" name="country_code" :value="old('country_code', $company->country_code)" required />
                                    <x-input-error class="mt-2" :messages="$errors->get('country_code')" />
                                </div>

                                <div>
                                    <x-input-label for="vat_id" :value="__('company.vat_id')" />
                                    <x-text-input id="vat_id" name="vat_id" type="text" class="mt-1 block w-full" :value="old('vat_id', $company->vat_id)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('vat_id')" />
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button>{{ __('company.save') }}</x-primary-button>

                                @if (session('status') === 'company-address-updated')
                                    <p
                                        x-data="{ show: true }"
                                        x-show="show"
                                        x-transition
                                        x-init="setTimeout(() => show = false, 2000)"
                                        class="text-sm text-green-600"
                                    >{{ __('company.saved') }}</p>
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
                                {{ __('company.waitinglist_headline') }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-600">
                                {{ __('company.waitinglist_sub') }}
                            </p>
                        </header>

                        <form method="post" action="{{ route('company.settings.update.waitinglist') }}" class="mt-6 space-y-6">
                            @csrf
                            @method('patch')

                            <div>
                                <x-input-label for="waitinglist_active" :value="__('company.waitinglist_enable')" />
                                <select id="waitinglist_active" name="waitinglist_active" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="0" {{ old('waitinglist_active', $settings->waitinglist_active) ? '' : 'selected' }}>{{ __('company.no') }}</option>
                                    <option value="1" {{ old('waitinglist_active', $settings->waitinglist_active) ? 'selected' : '' }}>{{ __('company.yes') }}</option>
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('waitinglist_active')" />
                            </div>

                            <div>
                                <x-input-label for="waitinglist_slug" :value="__('company.waitinglist_slug')" />
                                <div class="flex mt-1">
                                    <span class="inline-flex items-center px-3 text-sm text-gray-500 bg-gray-100 border border-r-0 border-gray-300 rounded-l-md w-full">
                                        {{ request()->getSchemeAndHttpHost() }}/public-waiting-list/
                                    </span>
                                    <x-text-input id="waitinglist_slug" name="waitinglist_slug" type="text" class="rounded-none rounded-r-md block w-full" :value="old('waitinglist_slug', $settings->waitinglist_slug)" required />
                                </div>
                                <p class="mt-1 text-sm text-gray-500">
                                    {{ __('company.waitinglist_url_info') }}
                                    <a href="{{ request()->getSchemeAndHttpHost() }}/public-waiting-list/{{ $settings->waitinglist_slug }}" class="text-blue-500 hover:text-blue-600" target="_blank">{{ __('company.waitinglist_preview') }}</a>
                                </p>
                                <x-input-error class="mt-2" :messages="$errors->get('waitinglist_slug')" />
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button>{{ __('company.save') }}</x-primary-button>

                                @if (session('status') === 'waitinglist-settings-updated')
                                    <p
                                        x-data="{ show: true }"
                                        x-show="show"
                                        x-transition
                                        x-init="setTimeout(() => show = false, 2000)"
                                        class="text-sm text-green-600"
                                    >{{ __('company.saved') }}</p>
                                @endif
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
