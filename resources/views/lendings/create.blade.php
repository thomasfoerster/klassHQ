<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Lending') }}
        </h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('lendings.store') }}">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="student_id" :value="__('Student')" />
                            <select id="student_id" name="student_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                                @foreach ($students as $studentOption)
                                    <option value="{{ $studentOption->id }}" {{ isset($student) && $student->id === $studentOption->id ? 'selected' : '' }}>
                                        {{ $studentOption->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('student_id')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="inventory_id" :value="__('Inventory Item')" />
                            <select id="inventory_id" name="inventory_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                                @foreach ($inventories as $inventoryOption)
                                    <option value="{{ $inventoryOption->id }}" {{ isset($inventory) && $inventory->id === $inventoryOption->id ? 'selected' : '' }}>
                                        {{ $inventoryOption->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('inventory_id')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="start_date" :value="__('Start Date')" />
                            <x-text-input id="start_date" class="block mt-1 w-full" type="date" name="start_date" :value="old('start_date', date('Y-m-d'))" required />
                            <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="end_date" :value="__('End Date')" />
                            <x-text-input id="end_date" class="block mt-1 w-full" type="date" name="end_date" :value="old('end_date', date('Y-m-d', strtotime('+1 month')))" required />
                            <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                        </div>

                        @if(isset($student))
                            <input type="hidden" name="redirect_to" value="student">
                        @endif

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ms-3">
                                {{ __('Create Lending') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
