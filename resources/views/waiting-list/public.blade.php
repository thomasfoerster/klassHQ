<x-guest-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="text-center">
                        <h1 class="text-2xl font-bold mb-2">{{ $company->name }}</h1>
                        <h2 class="text-xl font-bold mb-6">{{ __('waitinglist.headline') }}</h2>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-xl font-semibold mb-2">{{ __('waitinglist.company_info') }}</h2>
                        <p>{{ $company->name }}</p>
                        @if($company->street)
                            <p>{{ $company->street }}</p>
                        @endif
                        @if($company->zipcode || $company->city)
                            <p>{{ $company->zipcode }} {{ $company->city }}</p>
                        @endif
                    </div>

                    <div class="mb-8">
                        <h2 class="text-xl font-semibold mb-4">{{ __('waitinglist.join_headline') }}</h2>
                        <p class="mb-4">{{ __('waitinglist.join_info') }}</p>

                        @if (session('status') === 'waiting-list-entry-created')
                            <div class="mb-4 font-medium text-sm text-green-600">
                                {{ __('waitinglist.entry_created') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('waiting-list.store', ['slug' => request()->route('slug')]) }}">
                            @csrf

                            <!-- Name -->
                            <div class="mt-4">
                                <x-input-label for="name" :value="__('waitinglist.name')" />
                                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <!-- Email Address -->
                            <div class="mt-4">
                                <x-input-label for="email" :value="__('waitinglist.email')" />
                                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <!-- Phone -->
                            <div class="mt-4">
                                <x-input-label for="phone" :value="__('waitinglist.phone')" />
                                <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" />
                                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                            </div>

                            <!-- Address -->
                            <div class="mt-4">
                                <x-input-label for="street" :value="__('waitinglist.street')" />
                                <x-text-input id="street" class="block mt-1 w-full" type="text" name="street" :value="old('street')" />
                                <x-input-error :messages="$errors->get('street')" class="mt-2" />
                            </div>

                            <div class="mt-4 flex space-x-4">
                                <div class="w-1/3">
                                    <x-input-label for="zipcode" :value="__('waitinglist.zipcode')" />
                                    <x-text-input id="zipcode" class="block mt-1 w-full" type="text" name="zipcode" :value="old('zipcode')" />
                                    <x-input-error :messages="$errors->get('zipcode')" class="mt-2" />
                                </div>

                                <div class="w-2/3">
                                    <x-input-label for="city" :value="__('waitinglist.city')" />
                                    <x-text-input id="city" class="block mt-1 w-full" type="text" name="city" :value="old('city')" />
                                    <x-input-error :messages="$errors->get('city')" class="mt-2" />
                                </div>
                            </div>

                            <div class="mt-4">
                                <x-input-label for="country_code" :value="__('waitinglist.country')" />
                                <select id="country_code" name="country_code" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="AF">{{ __('Afghanistan') }}</option>
                                    <option value="AL">{{ __('Albania') }}</option>
                                    <option value="DZ">{{ __('Algeria') }}</option>
                                    <option value="AS">{{ __('American Samoa') }}</option>
                                    <option value="AD">{{ __('Andorra') }}</option>
                                    <option value="AO">{{ __('Angola') }}</option>
                                    <option value="AI">{{ __('Anguilla') }}</option>
                                    <option value="AQ">{{ __('Antarctica') }}</option>
                                    <option value="AG">{{ __('Antigua and Barbuda') }}</option>
                                    <option value="AR">{{ __('Argentina') }}</option>
                                    <option value="AM">{{ __('Armenia') }}</option>
                                    <option value="AW">{{ __('Aruba') }}</option>
                                    <option value="AU">{{ __('Australia') }}</option>
                                    <option value="AT">{{ __('Austria') }}</option>
                                    <option value="AZ">{{ __('Azerbaijan') }}</option>
                                    <option value="BS">{{ __('Bahamas') }}</option>
                                    <option value="BH">{{ __('Bahrain') }}</option>
                                    <option value="BD">{{ __('Bangladesh') }}</option>
                                    <option value="BB">{{ __('Barbados') }}</option>
                                    <option value="BY">{{ __('Belarus') }}</option>
                                    <option value="BE">{{ __('Belgium') }}</option>
                                    <option value="BZ">{{ __('Belize') }}</option>
                                    <option value="BJ">{{ __('Benin') }}</option>
                                    <option value="BM">{{ __('Bermuda') }}</option>
                                    <option value="BT">{{ __('Bhutan') }}</option>
                                    <option value="BO">{{ __('Bolivia') }}</option>
                                    <option value="BA">{{ __('Bosnia and Herzegovina') }}</option>
                                    <option value="BW">{{ __('Botswana') }}</option>
                                    <option value="BV">{{ __('Bouvet Island') }}</option>
                                    <option value="BR">{{ __('Brazil') }}</option>
                                    <option value="IO">{{ __('British Indian Ocean Territory') }}</option>
                                    <option value="BN">{{ __('Brunei Darussalam') }}</option>
                                    <option value="BG">{{ __('Bulgaria') }}</option>
                                    <option value="BF">{{ __('Burkina Faso') }}</option>
                                    <option value="BI">{{ __('Burundi') }}</option>
                                    <option value="KH">{{ __('Cambodia') }}</option>
                                    <option value="CM">{{ __('Cameroon') }}</option>
                                    <option value="CA">{{ __('Canada') }}</option>
                                    <option value="CV">{{ __('Cape Verde') }}</option>
                                    <option value="KY">{{ __('Cayman Islands') }}</option>
                                    <option value="CF">{{ __('Central African Republic') }}</option>
                                    <option value="TD">{{ __('Chad') }}</option>
                                    <option value="CL">{{ __('Chile') }}</option>
                                    <option value="CN">{{ __('China') }}</option>
                                    <option value="CX">{{ __('Christmas Island') }}</option>
                                    <option value="CC">{{ __('Cocos (Keeling) Islands') }}</option>
                                    <option value="CO">{{ __('Colombia') }}</option>
                                    <option value="KM">{{ __('Comoros') }}</option>
                                    <option value="CG">{{ __('Congo') }}</option>
                                    <option value="CD">{{ __('Congo, Democratic Republic') }}</option>
                                    <option value="CK">{{ __('Cook Islands') }}</option>
                                    <option value="CR">{{ __('Costa Rica') }}</option>
                                    <option value="CI">{{ __('Cote D\'Ivoire') }}</option>
                                    <option value="HR">{{ __('Croatia') }}</option>
                                    <option value="CU">{{ __('Cuba') }}</option>
                                    <option value="CY">{{ __('Cyprus') }}</option>
                                    <option value="CZ">{{ __('Czech Republic') }}</option>
                                    <option value="DK">{{ __('Denmark') }}</option>
                                    <option value="DJ">{{ __('Djibouti') }}</option>
                                    <option value="DM">{{ __('Dominica') }}</option>
                                    <option value="DO">{{ __('Dominican Republic') }}</option>
                                    <option value="EC">{{ __('Ecuador') }}</option>
                                    <option value="EG">{{ __('Egypt') }}</option>
                                    <option value="SV">{{ __('El Salvador') }}</option>
                                    <option value="GQ">{{ __('Equatorial Guinea') }}</option>
                                    <option value="ER">{{ __('Eritrea') }}</option>
                                    <option value="EE">{{ __('Estonia') }}</option>
                                    <option value="ET">{{ __('Ethiopia') }}</option>
                                    <option value="FK">{{ __('Falkland Islands') }}</option>
                                    <option value="FO">{{ __('Faroe Islands') }}</option>
                                    <option value="FJ">{{ __('Fiji') }}</option>
                                    <option value="FI">{{ __('Finland') }}</option>
                                    <option value="FR">{{ __('France') }}</option>
                                    <option value="GF">{{ __('French Guiana') }}</option>
                                    <option value="PF">{{ __('French Polynesia') }}</option>
                                    <option value="TF">{{ __('French Southern Territories') }}</option>
                                    <option value="GA">{{ __('Gabon') }}</option>
                                    <option value="GM">{{ __('Gambia') }}</option>
                                    <option value="GE">{{ __('Georgia') }}</option>
                                    <option value="DE" selected>{{ __('Germany') }}</option>
                                    <option value="GH">{{ __('Ghana') }}</option>
                                    <option value="GI">{{ __('Gibraltar') }}</option>
                                    <option value="GR">{{ __('Greece') }}</option>
                                    <option value="GL">{{ __('Greenland') }}</option>
                                    <option value="GD">{{ __('Grenada') }}</option>
                                    <option value="GP">{{ __('Guadeloupe') }}</option>
                                    <option value="GU">{{ __('Guam') }}</option>
                                    <option value="GT">{{ __('Guatemala') }}</option>
                                    <option value="GN">{{ __('Guinea') }}</option>
                                    <option value="GW">{{ __('Guinea-Bissau') }}</option>
                                    <option value="GY">{{ __('Guyana') }}</option>
                                    <option value="HT">{{ __('Haiti') }}</option>
                                    <option value="HM">{{ __('Heard Island and Mcdonald Islands') }}</option>
                                    <option value="VA">{{ __('Holy See (Vatican City State)') }}</option>
                                    <option value="HN">{{ __('Honduras') }}</option>
                                    <option value="HK">{{ __('Hong Kong') }}</option>
                                    <option value="HU">{{ __('Hungary') }}</option>
                                    <option value="IS">{{ __('Iceland') }}</option>
                                    <option value="IN">{{ __('India') }}</option>
                                    <option value="ID">{{ __('Indonesia') }}</option>
                                    <option value="IR">{{ __('Iran') }}</option>
                                    <option value="IQ">{{ __('Iraq') }}</option>
                                    <option value="IE">{{ __('Ireland') }}</option>
                                    <option value="IL">{{ __('Israel') }}</option>
                                    <option value="IT">{{ __('Italy') }}</option>
                                    <option value="JM">{{ __('Jamaica') }}</option>
                                    <option value="JP">{{ __('Japan') }}</option>
                                    <option value="JO">{{ __('Jordan') }}</option>
                                    <option value="KZ">{{ __('Kazakhstan') }}</option>
                                    <option value="KE">{{ __('Kenya') }}</option>
                                    <option value="KI">{{ __('Kiribati') }}</option>
                                    <option value="KP">{{ __('Korea, Democratic People\'s Republic of') }}</option>
                                    <option value="KR">{{ __('Korea, Republic of') }}</option>
                                    <option value="KW">{{ __('Kuwait') }}</option>
                                    <option value="KG">{{ __('Kyrgyzstan') }}</option>
                                    <option value="LA">{{ __('Lao People\'s Democratic Republic') }}</option>
                                    <option value="LV">{{ __('Latvia') }}</option>
                                    <option value="LB">{{ __('Lebanon') }}</option>
                                    <option value="LS">{{ __('Lesotho') }}</option>
                                    <option value="LR">{{ __('Liberia') }}</option>
                                    <option value="LY">{{ __('Libyan Arab Jamahiriya') }}</option>
                                    <option value="LI">{{ __('Liechtenstein') }}</option>
                                    <option value="LT">{{ __('Lithuania') }}</option>
                                    <option value="LU">{{ __('Luxembourg') }}</option>
                                    <option value="MO">{{ __('Macao') }}</option>
                                    <option value="MK">{{ __('North Macedonia') }}</option>
                                    <option value="MG">{{ __('Madagascar') }}</option>
                                    <option value="MW">{{ __('Malawi') }}</option>
                                    <option value="MY">{{ __('Malaysia') }}</option>
                                    <option value="MV">{{ __('Maldives') }}</option>
                                    <option value="ML">{{ __('Mali') }}</option>
                                    <option value="MT">{{ __('Malta') }}</option>
                                    <option value="MH">{{ __('Marshall Islands') }}</option>
                                    <option value="MQ">{{ __('Martinique') }}</option>
                                    <option value="MR">{{ __('Mauritania') }}</option>
                                    <option value="MU">{{ __('Mauritius') }}</option>
                                    <option value="YT">{{ __('Mayotte') }}</option>
                                    <option value="MX">{{ __('Mexico') }}</option>
                                    <option value="FM">{{ __('Micronesia, Federated States of') }}</option>
                                    <option value="MD">{{ __('Moldova, Republic of') }}</option>
                                    <option value="MC">{{ __('Monaco') }}</option>
                                    <option value="MN">{{ __('Mongolia') }}</option>
                                    <option value="MS">{{ __('Montserrat') }}</option>
                                    <option value="MA">{{ __('Morocco') }}</option>
                                    <option value="MZ">{{ __('Mozambique') }}</option>
                                    <option value="MM">{{ __('Myanmar') }}</option>
                                    <option value="NA">{{ __('Namibia') }}</option>
                                    <option value="NR">{{ __('Nauru') }}</option>
                                    <option value="NP">{{ __('Nepal') }}</option>
                                    <option value="NL">{{ __('Netherlands') }}</option>
                                    <option value="AN">{{ __('Netherlands Antilles') }}</option>
                                    <option value="NC">{{ __('New Caledonia') }}</option>
                                    <option value="NZ">{{ __('New Zealand') }}</option>
                                    <option value="NI">{{ __('Nicaragua') }}</option>
                                    <option value="NE">{{ __('Niger') }}</option>
                                    <option value="NG">{{ __('Nigeria') }}</option>
                                    <option value="NU">{{ __('Niue') }}</option>
                                    <option value="NF">{{ __('Norfolk Island') }}</option>
                                    <option value="MP">{{ __('Northern Mariana Islands') }}</option>
                                    <option value="NO">{{ __('Norway') }}</option>
                                    <option value="OM">{{ __('Oman') }}</option>
                                    <option value="PK">{{ __('Pakistan') }}</option>
                                    <option value="PW">{{ __('Palau') }}</option>
                                    <option value="PS">{{ __('Palestine') }}</option>
                                    <option value="PA">{{ __('Panama') }}</option>
                                    <option value="PG">{{ __('Papua New Guinea') }}</option>
                                    <option value="PY">{{ __('Paraguay') }}</option>
                                    <option value="PE">{{ __('Peru') }}</option>
                                    <option value="PH">{{ __('Philippines') }}</option>
                                    <option value="PN">{{ __('Pitcairn') }}</option>
                                    <option value="PL">{{ __('Poland') }}</option>
                                    <option value="PT">{{ __('Portugal') }}</option>
                                    <option value="PR">{{ __('Puerto Rico') }}</option>
                                    <option value="QA">{{ __('Qatar') }}</option>
                                    <option value="RE">{{ __('Reunion') }}</option>
                                    <option value="RO">{{ __('Romania') }}</option>
                                    <option value="RU">{{ __('Russian Federation') }}</option>
                                    <option value="RW">{{ __('Rwanda') }}</option>
                                    <option value="SH">{{ __('Saint Helena') }}</option>
                                    <option value="KN">{{ __('Saint Kitts and Nevis') }}</option>
                                    <option value="LC">{{ __('Saint Lucia') }}</option>
                                    <option value="PM">{{ __('Saint Pierre and Miquelon') }}</option>
                                    <option value="VC">{{ __('Saint Vincent and the Grenadines') }}</option>
                                    <option value="WS">{{ __('Samoa') }}</option>
                                    <option value="SM">{{ __('San Marino') }}</option>
                                    <option value="ST">{{ __('Sao Tome and Principe') }}</option>
                                    <option value="SA">{{ __('Saudi Arabia') }}</option>
                                    <option value="SN">{{ __('Senegal') }}</option>
                                    <option value="CS">{{ __('Serbia and Montenegro') }}</option>
                                    <option value="SC">{{ __('Seychelles') }}</option>
                                    <option value="SL">{{ __('Sierra Leone') }}</option>
                                    <option value="SG">{{ __('Singapore') }}</option>
                                    <option value="SK">{{ __('Slovakia') }}</option>
                                    <option value="SI">{{ __('Slovenia') }}</option>
                                    <option value="SB">{{ __('Solomon Islands') }}</option>
                                    <option value="SO">{{ __('Somalia') }}</option>
                                    <option value="ZA">{{ __('South Africa') }}</option>
                                    <option value="GS">{{ __('South Georgia and the South Sandwich Islands') }}</option>
                                    <option value="ES">{{ __('Spain') }}</option>
                                    <option value="LK">{{ __('Sri Lanka') }}</option>
                                    <option value="SD">{{ __('Sudan') }}</option>
                                    <option value="SR">{{ __('Suriname') }}</option>
                                    <option value="SJ">{{ __('Svalbard and Jan Mayen') }}</option>
                                    <option value="SZ">{{ __('Swaziland') }}</option>
                                    <option value="SE">{{ __('Sweden') }}</option>
                                    <option value="CH">{{ __('Switzerland') }}</option>
                                    <option value="SY">{{ __('Syrian Arab Republic') }}</option>
                                    <option value="TW">{{ __('Taiwan') }}</option>
                                    <option value="TJ">{{ __('Tajikistan') }}</option>
                                    <option value="TZ">{{ __('Tanzania, United Republic of') }}</option>
                                    <option value="TH">{{ __('Thailand') }}</option>
                                    <option value="TL">{{ __('Timor-Leste') }}</option>
                                    <option value="TG">{{ __('Togo') }}</option>
                                    <option value="TK">{{ __('Tokelau') }}</option>
                                    <option value="TO">{{ __('Tonga') }}</option>
                                    <option value="TT">{{ __('Trinidad and Tobago') }}</option>
                                    <option value="TN">{{ __('Tunisia') }}</option>
                                    <option value="TR">{{ __('Turkey') }}</option>
                                    <option value="TM">{{ __('Turkmenistan') }}</option>
                                    <option value="TC">{{ __('Turks and Caicos Islands') }}</option>
                                    <option value="TV">{{ __('Tuvalu') }}</option>
                                    <option value="UG">{{ __('Uganda') }}</option>
                                    <option value="UA">{{ __('Ukraine') }}</option>
                                    <option value="AE">{{ __('United Arab Emirates') }}</option>
                                    <option value="GB">{{ __('United Kingdom') }}</option>
                                    <option value="US">{{ __('United States') }}</option>
                                    <option value="UM">{{ __('United States Minor Outlying Islands') }}</option>
                                    <option value="UY">{{ __('Uruguay') }}</option>
                                    <option value="UZ">{{ __('Uzbekistan') }}</option>
                                    <option value="VU">{{ __('Vanuatu') }}</option>
                                    <option value="VE">{{ __('Venezuela') }}</option>
                                    <option value="VN">{{ __('Vietnam') }}</option>
                                    <option value="VG">{{ __('Virgin Islands, British') }}</option>
                                    <option value="VI">{{ __('Virgin Islands, U.S.') }}</option>
                                    <option value="WF">{{ __('Wallis and Futuna') }}</option>
                                    <option value="EH">{{ __('Western Sahara') }}</option>
                                    <option value="YE">{{ __('Yemen') }}</option>
                                    <option value="ZM">{{ __('Zambia') }}</option>
                                    <option value="ZW">{{ __('Zimbabwe') }}</option>
                                </select>
                                <x-input-error :messages="$errors->get('country_code')" class="mt-2" />
                            </div>

                            <!-- Teaching Lesson -->
                            <div class="mt-4">
                                <x-input-label for="teaching_lesson" :value="__('waitinglist.teaching_lesson')" />
                                <select id="teaching_lesson" name="teaching_lesson" required class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="" disabled {{ old('teaching_lesson') ? '' : 'selected' }}>{{ __('waitinglist.select_lesson') }}</option>
                                    @foreach($offerings as $offering)
                                        <option value="{{ $offering }}" {{ old('teaching_lesson') === $offering ? 'selected' : '' }}>{{ $offering }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('teaching_lesson')" class="mt-2" />
                            </div>

                            <div class="flex items-center justify-end mt-6">
                                <x-primary-button class="ml-3">
                                    {{ __('waitinglist.submit') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
