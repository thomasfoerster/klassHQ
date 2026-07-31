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
                                    <span class="inline-flex items-center px-3 text-sm text-gray-500 bg-gray-100 border border-r-0 border-gray-300 rounded-l-md">
                                        {{ request()->getSchemeAndHttpHost() }}/wl/
                                    </span>
                                    <x-text-input id="waitinglist_slug" name="waitinglist_slug" type="text" class="rounded-none rounded-r-md block w-full" :value="old('waitinglist_slug', $settings->waitinglist_slug)" required />
                                </div>
                                <x-input-error class="mt-2" :messages="$errors->get('waitinglist_slug')" />
                            </div>

                            <div>
                                <x-input-label for="waitinglist_offerings" :value="__('company.waitinglist_offerings')" />
                                <textarea
                                    id="waitinglist_offerings"
                                    name="waitinglist_offerings"
                                    rows="5"
                                    required
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    placeholder="{{ __('company.waitinglist_offerings_placeholder') }}"
                                >{{ old('waitinglist_offerings', implode("\n", $settings->waitinglist_offerings ?? [])) }}</textarea>
                                <p class="mt-2 text-sm text-gray-500">
                                    {{ __('company.waitinglist_offerings_info') }}
                                </p>
                                <x-input-error class="mt-2" :messages="$errors->get('waitinglist_offerings')" />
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

                        @if($settings->waitinglist_slug)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <div>
                                <x-input-label :value="__('company.waitinglist_url')" />
                                <div class="flex mt-1">
                                    <input 
                                        type="text" 
                                        id="waitinglist_full_url" 
                                        value="{{ request()->getSchemeAndHttpHost() }}/wl/{{ $settings->waitinglist_slug }}" 
                                        readonly 
                                        class="block w-full border-gray-300 bg-gray-50 text-gray-600 rounded-l-md shadow-sm text-sm"
                                    />
                                    <button 
                                        type="button" 
                                        onclick="copyWaitinglistUrl(event)"
                                        class="inline-flex items-center px-3 text-gray-500 bg-gray-100 border border-l-0 border-gray-300 rounded-r-md hover:bg-gray-200 transition-colors"
                                        title="{{ __('company.copy_url') }}"
                                    >
                                        <svg id="copy-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                        <svg id="check-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                </div>
                                <p class="mt-2 text-sm text-gray-500">
                                    {{ __('company.waitinglist_url_info') }}
                                </p>
                                <p class="mt-1 text-sm">
                                    <a href="{{ request()->getSchemeAndHttpHost() }}/wl/{{ $settings->waitinglist_slug }}" class="text-blue-500 hover:text-blue-600" target="_blank">{{ __('company.waitinglist_preview') }}</a>
                                </p>
                            </div>
                        </div>
                        @endif
                    </section>
                </div>
            </div>
        </div>
    </div>
    <script>
        function copyWaitinglistUrl(event) {
            event.preventDefault();
            
            const urlInput = document.getElementById('waitinglist_full_url');
            const copyIcon = document.getElementById('copy-icon');
            const checkIcon = document.getElementById('check-icon');
            
            navigator.clipboard.writeText(urlInput.value).then(() => {
                copyIcon.classList.add('hidden');
                checkIcon.classList.remove('hidden');
                
                setTimeout(() => {
                    copyIcon.classList.remove('hidden');
                    checkIcon.classList.add('hidden');
                }, 2000);
            });
        }
    </script>
</x-app-layout>
