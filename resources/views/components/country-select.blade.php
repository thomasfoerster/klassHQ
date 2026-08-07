@php
    $countries = __("countries");
    asort($countries);
@endphp
<select
    @if(isset($id)) id="{{ $id }}" @endif
    name="{{ $name ?? 'country_code' }}"
    {{ $attributes->merge(['class' => 'mt-1 block w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-md shadow-sm']) }}
    @if(isset($required) && $required) required @endif
>
    @foreach($countries as $code => $label)
        <option value="{{ $code }}" {{ (old($name ?? 'country_code', $value ?? null) === $code) ? 'selected' : '' }}>{{ $label }}</option>
    @endforeach
</select>
