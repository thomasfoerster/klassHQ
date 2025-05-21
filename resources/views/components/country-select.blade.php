<select
    @if(isset($id)) id="{{ $id }}" @endif
    name="{{ $name ?? 'country_code' }}"
    {{ $attributes->merge(['class' => 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm']) }}
    @if(isset($required) && $required) required @endif
>
    <option value="AF" {{ (old($name ?? 'country_code', $value ?? null) === 'AF') ? 'selected' : '' }}>{{ __('Afghanistan') }}</option>
    <option value="AL" {{ (old($name ?? 'country_code', $value ?? null) === 'AL') ? 'selected' : '' }}>{{ __('Albania') }}</option>
    <option value="DZ" {{ (old($name ?? 'country_code', $value ?? null) === 'DZ') ? 'selected' : '' }}>{{ __('Algeria') }}</option>
    <option value="AD" {{ (old($name ?? 'country_code', $value ?? null) === 'AD') ? 'selected' : '' }}>{{ __('Andorra') }}</option>
    <option value="AR" {{ (old($name ?? 'country_code', $value ?? null) === 'AR') ? 'selected' : '' }}>{{ __('Argentina') }}</option>
    <option value="AU" {{ (old($name ?? 'country_code', $value ?? null) === 'AU') ? 'selected' : '' }}>{{ __('Australia') }}</option>
    <option value="AT" {{ (old($name ?? 'country_code', $value ?? null) === 'AT') ? 'selected' : '' }}>{{ __('Austria') }}</option>
    <option value="BE" {{ (old($name ?? 'country_code', $value ?? null) === 'BE') ? 'selected' : '' }}>{{ __('Belgium') }}</option>
    <option value="BR" {{ (old($name ?? 'country_code', $value ?? null) === 'BR') ? 'selected' : '' }}>{{ __('Brazil') }}</option>
    <option value="BG" {{ (old($name ?? 'country_code', $value ?? null) === 'BG') ? 'selected' : '' }}>{{ __('Bulgaria') }}</option>
    <option value="CA" {{ (old($name ?? 'country_code', $value ?? null) === 'CA') ? 'selected' : '' }}>{{ __('Canada') }}</option>
    <option value="CL" {{ (old($name ?? 'country_code', $value ?? null) === 'CL') ? 'selected' : '' }}>{{ __('Chile') }}</option>
    <option value="CN" {{ (old($name ?? 'country_code', $value ?? null) === 'CN') ? 'selected' : '' }}>{{ __('China') }}</option>
    <option value="CO" {{ (old($name ?? 'country_code', $value ?? null) === 'CO') ? 'selected' : '' }}>{{ __('Colombia') }}</option>
    <option value="HR" {{ (old($name ?? 'country_code', $value ?? null) === 'HR') ? 'selected' : '' }}>{{ __('Croatia') }}</option>
    <option value="CY" {{ (old($name ?? 'country_code', $value ?? null) === 'CY') ? 'selected' : '' }}>{{ __('Cyprus') }}</option>
    <option value="CZ" {{ (old($name ?? 'country_code', $value ?? null) === 'CZ') ? 'selected' : '' }}>{{ __('Czech Republic') }}</option>
    <option value="DK" {{ (old($name ?? 'country_code', $value ?? null) === 'DK') ? 'selected' : '' }}>{{ __('Denmark') }}</option>
    <option value="EG" {{ (old($name ?? 'country_code', $value ?? null) === 'EG') ? 'selected' : '' }}>{{ __('Egypt') }}</option>
    <option value="EE" {{ (old($name ?? 'country_code', $value ?? null) === 'EE') ? 'selected' : '' }}>{{ __('Estonia') }}</option>
    <option value="FI" {{ (old($name ?? 'country_code', $value ?? null) === 'FI') ? 'selected' : '' }}>{{ __('Finland') }}</option>
    <option value="FR" {{ (old($name ?? 'country_code', $value ?? null) === 'FR') ? 'selected' : '' }}>{{ __('France') }}</option>
    <option value="DE" {{ (old($name ?? 'country_code', $value ?? null) === 'DE') ? 'selected' : '' }}>{{ __('Germany') }}</option>
    <option value="GR" {{ (old($name ?? 'country_code', $value ?? null) === 'GR') ? 'selected' : '' }}>{{ __('Greece') }}</option>
    <option value="HK" {{ (old($name ?? 'country_code', $value ?? null) === 'HK') ? 'selected' : '' }}>{{ __('Hong Kong') }}</option>
    <option value="HU" {{ (old($name ?? 'country_code', $value ?? null) === 'HU') ? 'selected' : '' }}>{{ __('Hungary') }}</option>
    <option value="IS" {{ (old($name ?? 'country_code', $value ?? null) === 'IS') ? 'selected' : '' }}>{{ __('Iceland') }}</option>
    <option value="IN" {{ (old($name ?? 'country_code', $value ?? null) === 'IN') ? 'selected' : '' }}>{{ __('India') }}</option>
    <option value="ID" {{ (old($name ?? 'country_code', $value ?? null) === 'ID') ? 'selected' : '' }}>{{ __('Indonesia') }}</option>
    <option value="IE" {{ (old($name ?? 'country_code', $value ?? null) === 'IE') ? 'selected' : '' }}>{{ __('Ireland') }}</option>
    <option value="IL" {{ (old($name ?? 'country_code', $value ?? null) === 'IL') ? 'selected' : '' }}>{{ __('Israel') }}</option>
    <option value="IT" {{ (old($name ?? 'country_code', $value ?? null) === 'IT') ? 'selected' : '' }}>{{ __('Italy') }}</option>
    <option value="JP" {{ (old($name ?? 'country_code', $value ?? null) === 'JP') ? 'selected' : '' }}>{{ __('Japan') }}</option>
    <option value="LV" {{ (old($name ?? 'country_code', $value ?? null) === 'LV') ? 'selected' : '' }}>{{ __('Latvia') }}</option>
    <option value="LI" {{ (old($name ?? 'country_code', $value ?? null) === 'LI') ? 'selected' : '' }}>{{ __('Liechtenstein') }}</option>
    <option value="LT" {{ (old($name ?? 'country_code', $value ?? null) === 'LT') ? 'selected' : '' }}>{{ __('Lithuania') }}</option>
    <option value="LU" {{ (old($name ?? 'country_code', $value ?? null) === 'LU') ? 'selected' : '' }}>{{ __('Luxembourg') }}</option>
    <option value="MY" {{ (old($name ?? 'country_code', $value ?? null) === 'MY') ? 'selected' : '' }}>{{ __('Malaysia') }}</option>
    <option value="MT" {{ (old($name ?? 'country_code', $value ?? null) === 'MT') ? 'selected' : '' }}>{{ __('Malta') }}</option>
    <option value="MX" {{ (old($name ?? 'country_code', $value ?? null) === 'MX') ? 'selected' : '' }}>{{ __('Mexico') }}</option>
    <option value="MC" {{ (old($name ?? 'country_code', $value ?? null) === 'MC') ? 'selected' : '' }}>{{ __('Monaco') }}</option>
    <option value="NL" {{ (old($name ?? 'country_code', $value ?? null) === 'NL') ? 'selected' : '' }}>{{ __('Netherlands') }}</option>
    <option value="NZ" {{ (old($name ?? 'country_code', $value ?? null) === 'NZ') ? 'selected' : '' }}>{{ __('New Zealand') }}</option>
    <option value="NO" {{ (old($name ?? 'country_code', $value ?? null) === 'NO') ? 'selected' : '' }}>{{ __('Norway') }}</option>
    <option value="PL" {{ (old($name ?? 'country_code', $value ?? null) === 'PL') ? 'selected' : '' }}>{{ __('Poland') }}</option>
    <option value="PT" {{ (old($name ?? 'country_code', $value ?? null) === 'PT') ? 'selected' : '' }}>{{ __('Portugal') }}</option>
    <option value="RO" {{ (old($name ?? 'country_code', $value ?? null) === 'RO') ? 'selected' : '' }}>{{ __('Romania') }}</option>
    <option value="RU" {{ (old($name ?? 'country_code', $value ?? null) === 'RU') ? 'selected' : '' }}>{{ __('Russia') }}</option>
    <option value="SA" {{ (old($name ?? 'country_code', $value ?? null) === 'SA') ? 'selected' : '' }}>{{ __('Saudi Arabia') }}</option>
    <option value="SG" {{ (old($name ?? 'country_code', $value ?? null) === 'SG') ? 'selected' : '' }}>{{ __('Singapore') }}</option>
    <option value="SK" {{ (old($name ?? 'country_code', $value ?? null) === 'SK') ? 'selected' : '' }}>{{ __('Slovakia') }}</option>
    <option value="SI" {{ (old($name ?? 'country_code', $value ?? null) === 'SI') ? 'selected' : '' }}>{{ __('Slovenia') }}</option>
    <option value="ZA" {{ (old($name ?? 'country_code', $value ?? null) === 'ZA') ? 'selected' : '' }}>{{ __('South Africa') }}</option>
    <option value="KR" {{ (old($name ?? 'country_code', $value ?? null) === 'KR') ? 'selected' : '' }}>{{ __('South Korea') }}</option>
    <option value="ES" {{ (old($name ?? 'country_code', $value ?? null) === 'ES') ? 'selected' : '' }}>{{ __('Spain') }}</option>
    <option value="SE" {{ (old($name ?? 'country_code', $value ?? null) === 'SE') ? 'selected' : '' }}>{{ __('Sweden') }}</option>
    <option value="CH" {{ (old($name ?? 'country_code', $value ?? null) === 'CH') ? 'selected' : '' }}>{{ __('Switzerland') }}</option>
    <option value="TW" {{ (old($name ?? 'country_code', $value ?? null) === 'TW') ? 'selected' : '' }}>{{ __('Taiwan') }}</option>
    <option value="TH" {{ (old($name ?? 'country_code', $value ?? null) === 'TH') ? 'selected' : '' }}>{{ __('Thailand') }}</option>
    <option value="TR" {{ (old($name ?? 'country_code', $value ?? null) === 'TR') ? 'selected' : '' }}>{{ __('Turkey') }}</option>
    <option value="UA" {{ (old($name ?? 'country_code', $value ?? null) === 'UA') ? 'selected' : '' }}>{{ __('Ukraine') }}</option>
    <option value="AE" {{ (old($name ?? 'country_code', $value ?? null) === 'AE') ? 'selected' : '' }}>{{ __('United Arab Emirates') }}</option>
    <option value="GB" {{ (old($name ?? 'country_code', $value ?? null) === 'GB') ? 'selected' : '' }}>{{ __('United Kingdom') }}</option>
    <option value="US" {{ (old($name ?? 'country_code', $value ?? null) === 'US') ? 'selected' : '' }}>{{ __('United States') }}</option>
    <option value="VN" {{ (old($name ?? 'country_code', $value ?? null) === 'VN') ? 'selected' : '' }}>{{ __('Vietnam') }}</option>
</select> 