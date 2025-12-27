<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h1 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $student->name }}
            </h1>
            <a href="{{ route('students') }}" class="px-4 py-2 bg-gray-200 rounded-md text-gray-700 hover:bg-gray-300">
                &larr; {{ __('students.headline') }}
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @include('layouts.flash')

            <!-- Student Information Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-start mb-4">
                        <h2 class="text-lg font-medium text-gray-900">{{ __('students.student_info') }}</h2>
                        <button
                            type="button"
                            class="inline-flex items-center px-3 py-1 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            onclick="document.getElementById('edit-student-modal').classList.remove('hidden')"
                        >
                            {{ __('students.edit') }}
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">{{ __('students.contact_info') }}</h3>
                            <p class="mt-1">Email: {{ $student->email }}</p>
                            <p class="mt-1">Phone: {{ $student->phone }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">{{ __('students.address') }}</h3>
                            <p class="mt-1">{{ $student->street }}</p>
                            <p class="mt-1">{{ $student->zipcode }} {{ $student->city }}</p>
                            <p class="mt-1">{{ __('countries.' . $student->countryCode) }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">{{ __('students.student_id') }}</h3>
                            <p class="mt-1">{{ __('students.uuid') }}: {{ $student->uuid }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Two Column Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column (2/3) - Attendance Tracking -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h2 class="text-lg font-semibold mb-4">{{ __('students.attendance_tracking') }}</h2>

                            <!-- Attendance Form -->
                            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                                <h3 class="text-md font-medium mb-3">{{ __('students.record_attendance') }}</h3>
                                <form action="{{ route('students.attendance.store', $student->uuid) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                    @csrf
                                    <div>
                                        <label for="date" class="block text-sm font-medium text-gray-700">{{ __('students.date') }}</label>
                                        <input type="date" id="date" name="date" value="{{ date('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label for="hour" class="block text-sm font-medium text-gray-700">{{ __('students.hour') }}</label>
                                            <select id="hour" name="hour" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                                @foreach($hours as $hour)
                                                    <option value="{{ $loop->index }}" {{ $loop->index == $currentHour ? 'selected' : '' }}>{{ $hour }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label for="minute" class="block text-sm font-medium text-gray-700">{{ __('students.minute') }}</label>
                                            <select id="minute" name="minute" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                                @foreach($minutes as $minute)
                                                    <option value="{{ $loop->index * 5 }}" {{ $loop->index * 5 == $currentMinute ? 'selected' : '' }}>{{ $minute }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div>
                                        <label for="status" class="block text-sm font-medium text-gray-700">{{ __('students.status') }}</label>
                                        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                            <option value="attended">{{ __('students.attended') }}</option>
                                            <option value="excused">{{ __('students.excused') }}</option>
                                            <option value="unexcused">{{ __('students.unexcused') }}</option>
                                        </select>
                                    </div>
                                    <div class="md:col-span-2 lg:col-span-4">
                                        <label for="notes" class="block text-sm font-medium text-gray-700">{{ __('students.notes') }}</label>
                                        <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                                    </div>
                                    <div>
                                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                            {{ __('students.save_record') }}
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Attendance Records -->
                            <h3 class="text-md font-medium mb-3">{{ __('students.attendance_history') }}</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('students.date') }}</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('students.time') }}</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('students.status') }}</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('students.notes') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @forelse($attendanceRecords as $record)
                                            <tr class="{{ $record->status === 'attended' ? 'bg-green-50' : ($record->status === 'unexcused' ? 'bg-red-50' : 'bg-yellow-50') }}">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $record->date->format('Y-m-d') }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $record->time->format('H:i') }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $record->status === 'attended' ? 'bg-green-100 text-green-800' : ($record->status === 'unexcused' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                        {{ ucfirst($record->status) }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-sm">{{ $record->notes }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">{{ __('students.no_attendance') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column (1/3) - Teaching Agreements and Guardians -->
                <div>
                    <!-- Teaching Agreements -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6 text-gray-900">
                            <div class="flex justify-between items-center mb-4">
                                <h2 class="text-lg font-semibold">{{ __('students.teaching_agreements') }}</h2>
                                <button
                                    type="button"
                                    class="inline-flex items-center px-3 py-1 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                    onclick="document.getElementById('add-teaching-agreement-modal').classList.remove('hidden')"
                                >
                                    {{ __('students.add_agreement') }}
                                </button>
                            </div>

                            @if(isset($teachingAgreements) && $teachingAgreements->count() > 0)
                                @foreach($teachingAgreements as $agreement)
                                    <div class="mb-4 p-4 border {{ $agreement->isActive() ? 'border-green-200 bg-green-50' : 'border-gray-200 bg-gray-50' }} rounded-lg">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $agreement->isActive() ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                {{ $agreement->isActive() ? __('students.active') : __('students.completed') }}
                                            </span>
                                            <div class="flex space-x-2">
                                                <button
                                                    type="button"
                                                    class="text-blue-600 hover:text-blue-800"
                                                    onclick="openEditAgreementModal('{{ $agreement->uuid }}')"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </button>
                                                <button
                                                    type="button"
                                                    class="text-red-600 hover:text-red-800"
                                                    onclick="confirmDeleteAgreement('{{ $agreement->uuid }}')"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>

                                        <h3 class="font-medium">{{ $agreement->title }}</h3>
                                        <div class="mt-2 space-y-1 text-sm">
                                            <p>
                                                <span class="font-medium">{{ __('students.period') }}:</span>
                                                {{ $agreement->start_date->format('Y-m-d') }} {{ __('students.to') }} {{ $agreement->end_date->format('Y-m-d') }}
                                            </p>
                                            <p><span class="font-medium">{{ __('students.schedule') }}:</span> {{ $weekdays[$agreement->weekday] }}s at {{ \Carbon\Carbon::parse($agreement->time)->format('H:i') }}, {{ $agreement->duration }} {{ __('students.duration') }}</p>
                                            <p><span class="font-medium">{{ __('students.interval') }}:</span> {{ $intervals[$agreement->interval] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p>No teaching agreements registered for this student.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Guardians -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <div class="flex justify-between items-center mb-4">
                                <h2 class="text-lg font-semibold">{{ __('students.guardians') }}</h2>
                                <button
                                    type="button"
                                    class="inline-flex items-center px-3 py-1 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                    onclick="document.getElementById('add-guardian-modal').classList.remove('hidden')"
                                >
                                    {{ __('students.add_guardian') }}
                                </button>
                            </div>

                            @if($guardians->count() > 0)
                                @foreach($guardians as $guardian)
                                    <div class="mb-4 p-4 border border-gray-200 rounded-lg">
                                        <div class="flex justify-between">
                                            <h3 class="font-medium">{{ $guardian->name }}</h3>
                                            <div class="flex space-x-2">
                                                <button
                                                    type="button"
                                                    class="text-blue-600 hover:text-blue-800"
                                                    onclick="openEditGuardianModal('{{ $guardian->uuid }}')"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </button>
                                                <button
                                                    type="button"
                                                    class="text-red-600 hover:text-red-800"
                                                    onclick="confirmDeleteGuardian('{{ $guardian->uuid }}')"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="mt-2 space-y-1 text-sm">
                                            @if($guardian->email)
                                                <p><span class="font-medium">Email:</span> {{ $guardian->email }}</p>
                                            @endif

                                            @if($guardian->phone)
                                                <p><span class="font-medium">Phone:</span> {{ $guardian->phone }}</p>
                                            @endif

                                            @if($guardian->street)
                                                <p><span class="font-medium">Address:</span><br>
                                                {{ $guardian->street }}<br>
                                                {{ $guardian->zipcode }} {{ $guardian->city }}<br>
                                                {{ __('countries.' . $guardian->countryCode) }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p>{{ __('students.no_guardians') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lendings Section -->
            <div class="mt-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-lg font-semibold">{{ __('students.lendings') }}</h2>
                            <button
                                type="button"
                                class="inline-flex items-center px-3 py-1 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                onclick="document.getElementById('add-lending-modal').classList.remove('hidden')"
                            >
                                {{ __('students.add_lending') }}
                            </button>
                        </div>

                        @if(isset($lendings) && $lendings->count() > 0)
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('students.inventory_item') }}</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('students.start_date') }}</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('students.end_date') }}</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('students.return_date') }}</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('students.status') }}</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"></th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($lendings as $lending)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <a href="{{ route('inventory.show', $lending->inventory->uuid) }}" class="text-indigo-600 hover:text-indigo-900">
                                                    {{ $lending->inventory->name }}
                                                </a>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $lending->start_date->format('Y-m-d') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $lending->end_date->format('Y-m-d') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($lending->return_date)
                                                    {{ $lending->return_date->format('Y-m-d') }}
                                                    @if($lending->return_comment)
                                                        <span class="text-gray-400 text-xs block">{{ Str::limit($lending->return_comment, 30) }}</span>
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $lending->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                    {{ ucfirst($lending->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                                @if($lending->status === 'active')
                                                    <button
                                                        type="button"
                                                        class="text-indigo-600 hover:text-indigo-900"
                                                        onclick="openReturnLendingModal('{{ $lending->uuid }}')"
                                                    >
                                                        {{ __('students.return') }}
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-sm text-gray-600">{{ __('students.no_lendings') }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Danger Zone -->
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-50 overflow-hidden shadow-sm sm:rounded-lg border border-red-100">
                <div class="p-6 text-gray-900">
                    <h2 class="text-lg font-semibold text-red-800 mb-4">{{ __('students.danger_zone') }}</h2>
                    <p class="mb-4">{{ __('students.danger_zone_info') }}</p>
                    <button
                        type="button"
                        class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150"
                        onclick="document.getElementById('delete-student-modal').classList.remove('hidden')"
                    >
                        {{ __('students.delete_student') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Guardian Modal -->
    <div id="add-guardian-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                            {{ __('students.add_guardian') }}
                        </h3>

                        <form action="{{ route('guardians.store', $student->uuid) }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label for="name" class="block text-sm font-medium text-gray-700">{{ __('students.name') }}</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="email" class="block text-sm font-medium text-gray-700">{{ __('students.email') }}</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="phone" class="block text-sm font-medium text-gray-700">{{ __('students.phone') }}</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('phone')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="street" class="block text-sm font-medium text-gray-700">{{ __('students.street') }}</label>
                                <input type="text" name="street" id="street" value="{{ old('street') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('street')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label for="zipcode" class="block text-sm font-medium text-gray-700">{{ __('students.zipcode') }}</label>
                                    <input type="text" name="zipcode" id="zipcode" value="{{ old('zipcode') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('zipcode')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="city" class="block text-sm font-medium text-gray-700">{{ __('students.city') }}</label>
                                    <input type="text" name="city" id="city" value="{{ old('city') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('city')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="countryCode" class="block text-sm font-medium text-gray-700">{{ __('students.country_code') }}</label>
                                <x-country-select id="countryCode" name="countryCode" :value="old('countryCode', $company->country_code)" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required />
                                @error('countryCode')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                                <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                                    {{ __('students.add_guardian') }}
                                </button>
                                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" onclick="document.getElementById('add-guardian-modal').classList.add('hidden')">
                                    {{ __('students.cancel') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Guardian Confirmation Modal -->
    <div id="delete-guardian-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-md sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            {{ __('students.delete_guardian') }}
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">
                                {{ __('students.delete_guardian_confirm') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <form id="delete-guardian-form" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                        {{ __('students.delete_guardian') }}
                    </button>
                </form>
                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" onclick="document.getElementById('delete-guardian-modal').classList.add('hidden')">
                    {{ __('students.cancel') }}
                </button>
            </div>
        </div>
    </div>

    <!-- Delete Teaching Agreement Confirmation Modal -->
    <div id="delete-teaching-agreement-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-md sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            {{ __('students.delete_agreement') }}
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">
                                {{ __('students.delete_agreement_confirm') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <form id="delete-teaching-agreement-form" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                        {{ __('students.delete_agreement') }}
                    </button>
                </form>
                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" onclick="document.getElementById('delete-teaching-agreement-modal').classList.add('hidden')">
                    {{ __('students.cancel') }}
                </button>
            </div>
        </div>
    </div>

    <!-- Delete Student Confirmation Modal -->
    <div id="delete-student-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-md sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            {{ __('students.delete_student') }}
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">
                                {{ __('students.delete_student_confirm') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <form action="{{ route('students.destroy', $student->uuid) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                        {{ __('students.delete_student') }}
                    </button>
                </form>
                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" onclick="document.getElementById('delete-student-modal').classList.add('hidden')">
                    {{ __('students.cancel') }}
                </button>
            </div>
        </div>
    </div>

    <!-- Add Lending Modal -->
    <div id="add-lending-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                            {{ __('students.add_lending') }}
                        </h3>

                        <form action="{{ route('lendings.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ $student->id }}">

                            <div class="mb-4">
                                <label for="inventory_id" class="block text-sm font-medium text-gray-700">{{ __('students.inventory_item') }}</label>
                                <select id="inventory_id" name="inventory_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                    <option value="">{{ __('students.select_inventory') }}</option>
                                    @foreach(App\Models\Inventory::orderBy('name')->get() as $inventory)
                                        <option value="{{ $inventory->id }}">{{ $inventory->name }}</option>
                                    @endforeach
                                </select>
                                @error('inventory_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="start_date" class="block text-sm font-medium text-gray-700">{{ __('students.start_date') }}</label>
                                <input type="date" name="start_date" id="start_date" value="{{ date('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                @error('start_date')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="end_date" class="block text-sm font-medium text-gray-700">{{ __('students.end_date') }}</label>
                                <input type="date" name="end_date" id="end_date" value="{{ date('Y-m-d', strtotime('+1 month')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                @error('end_date')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex justify-end mt-4 space-x-3">
                                <button
                                    type="button"
                                    class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                    onclick="document.getElementById('add-lending-modal').classList.add('hidden')"
                                >
                                    {{ __('students.cancel') }}
                                </button>
                                <button
                                    type="submit"
                                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                >
                                    {{ __('students.create_lending') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Student Modal -->
    <div id="edit-student-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                            {{ __('students.edit_student') }}
                        </h3>

                        <form action="{{ route('students.update', $student->uuid) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label for="name" class="block text-sm font-medium text-gray-700">{{ __('students.name') }}</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $student->name) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="email" class="block text-sm font-medium text-gray-700">{{ __('students.email') }}</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $student->email) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="phone" class="block text-sm font-medium text-gray-700">{{ __('students.phone') }}</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone', $student->phone) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('phone')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="street" class="block text-sm font-medium text-gray-700">{{ __('students.street') }}</label>
                                <input type="text" name="street" id="street" value="{{ old('street', $student->street) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('street')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="zipcode" class="block text-sm font-medium text-gray-700">{{ __('students.zipcode') }}</label>
                                    <input type="text" name="zipcode" id="zipcode" value="{{ old('zipcode', $student->zipcode) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('zipcode')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="city" class="block text-sm font-medium text-gray-700">{{ __('students.city') }}</label>
                                    <input type="text" name="city" id="city" value="{{ old('city', $student->city) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('city')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="countryCode" class="block text-sm font-medium text-gray-700">{{ __('students.country_code') }}</label>
                                <x-country-select id="countryCode" name="countryCode" :value="old('countryCode', $student->countryCode)" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required />
                                @error('countryCode')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex justify-end mt-4 space-x-3">
                                <button
                                    type="button"
                                    class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                    onclick="document.getElementById('edit-student-modal').classList.add('hidden')"
                                >
                                    {{ __('students.cancel') }}
                                </button>
                                <button
                                    type="submit"
                                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                >
                                    {{ __('students.update_student') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Teaching Agreement Modal -->
    <div id="add-teaching-agreement-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                            {{ __('students.add_agreement') }}
                        </h3>

                        <form action="{{ route('teaching-agreements.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ $student->id }}">

                            <div class="mb-4">
                                <label for="title" class="block text-sm font-medium text-gray-700">{{ __('students.title') }}</label>
                                <input type="text" name="title" id="title" value="{{ old('title') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                @error('title')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="start_date" class="block text-sm font-medium text-gray-700">{{ __('students.start_date') }}</label>
                                    <input type="date" name="start_date" id="start_date" value="{{ old('start_date', date('Y-m-d')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                    @error('start_date')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="end_date" class="block text-sm font-medium text-gray-700">{{ __('students.end_date') }}</label>
                                    <input type="date" name="end_date" id="end_date" value="{{ old('end_date', date('Y-m-d', strtotime('+6 months'))) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                    @error('end_date')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="interval" class="block text-sm font-medium text-gray-700">{{ __('students.interval') }}</label>
                                <select name="interval" id="interval" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                    @foreach($intervals as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('interval')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-3 gap-4 mb-4">
                                <div>
                                    <label for="weekday" class="block text-sm font-medium text-gray-700">{{ __('students.weekday') }}</label>
                                    <select name="weekday" id="weekday" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                        @foreach($weekdays as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('weekday')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="time" class="block text-sm font-medium text-gray-700">{{ __('students.time_label') }}</label>
                                    <input type="time" name="time" id="time" value="{{ old('time', '14:00') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                    @error('time')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="duration" class="block text-sm font-medium text-gray-700">{{ __('students.duration') }}</label>
                                    <select name="duration" id="duration" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                        @foreach($durations as $duration)
                                            <option value="{{ $duration }}">{{ $duration }}</option>
                                        @endforeach
                                    </select>
                                    @error('duration')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="flex justify-end mt-4 space-x-3">
                                <button
                                    type="button"
                                    class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                    onclick="document.getElementById('add-teaching-agreement-modal').classList.add('hidden')"
                                >
                                    {{ __('students.cancel') }}
                                </button>
                                <button
                                    type="submit"
                                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                >
                                    {{ __('students.create_agreement') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Teaching Agreement Modal -->
    <div id="edit-teaching-agreement-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                            {{ __('students.edit_agreement') }}
                        </h3>

                        <form id="edit-teaching-agreement-form" action="" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label for="edit_title" class="block text-sm font-medium text-gray-700">{{ __('students.title') }}</label>
                                <input type="text" name="title" id="edit_title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                @error('title')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="edit_start_date" class="block text-sm font-medium text-gray-700">{{ __('students.start_date') }}</label>
                                    <input type="date" name="start_date" id="edit_start_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                    @error('start_date')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="edit_end_date" class="block text-sm font-medium text-gray-700">{{ __('students.end_date') }}</label>
                                    <input type="date" name="end_date" id="edit_end_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                    @error('end_date')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="edit_interval" class="block text-sm font-medium text-gray-700">{{ __('students.interval') }}</label>
                                <select name="interval" id="edit_interval" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                    @foreach($intervals as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('interval')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-3 gap-4 mb-4">
                                <div>
                                    <label for="edit_weekday" class="block text-sm font-medium text-gray-700">{{ __('students.weekday') }}</label>
                                    <select name="weekday" id="edit_weekday" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                        @foreach($weekdays as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('weekday')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="edit_time" class="block text-sm font-medium text-gray-700">{{ __('students.time_label') }}</label>
                                    <input type="time" name="time" id="edit_time" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                    @error('time')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="edit_duration" class="block text-sm font-medium text-gray-700">{{ __('students.duration') }}</label>
                                    <select name="duration" id="edit_duration" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                        @foreach($durations as $duration)
                                            <option value="{{ $duration }}">{{ $duration }}</option>
                                        @endforeach
                                    </select>
                                    @error('duration')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="flex justify-end mt-4 space-x-3">
                                <button
                                    type="button"
                                    class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                    onclick="document.getElementById('edit-teaching-agreement-modal').classList.add('hidden')"
                                >
                                    {{ __('students.cancel') }}
                                </button>
                                <button
                                    type="submit"
                                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                >
                                    {{ __('students.update_agreement') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Guardian Modal -->
    <div id="edit-guardian-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                            {{ __('students.edit_guardian') }}
                        </h3>

                        <form id="edit-guardian-form" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label for="edit_guardian_name" class="block text-sm font-medium text-gray-700">{{ __('students.name') }}</label>
                                <input type="text" name="name" id="edit_guardian_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="edit_guardian_email" class="block text-sm font-medium text-gray-700">{{ __('students.email') }}</label>
                                <input type="email" name="email" id="edit_guardian_email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="edit_guardian_phone" class="block text-sm font-medium text-gray-700">{{ __('students.phone') }}</label>
                                <input type="text" name="phone" id="edit_guardian_phone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('phone')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="edit_guardian_street" class="block text-sm font-medium text-gray-700">{{ __('students.street') }}</label>
                                <input type="text" name="street" id="edit_guardian_street" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('street')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label for="edit_guardian_zipcode" class="block text-sm font-medium text-gray-700">{{ __('students.zipcode') }}</label>
                                    <input type="text" name="zipcode" id="edit_guardian_zipcode" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('zipcode')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="edit_guardian_city" class="block text-sm font-medium text-gray-700">{{ __('students.city') }}</label>
                                    <input type="text" name="city" id="edit_guardian_city" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('city')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="edit_guardian_countryCode" class="block text-sm font-medium text-gray-700">{{ __('students.country_code') }}</label>
                                <x-country-select id="edit_guardian_countryCode" name="countryCode" value="" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required />
                                @error('countryCode')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                                <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                                    {{ __('students.update_guardian') }}
                                </button>
                                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" onclick="document.getElementById('edit-guardian-modal').classList.add('hidden')">
                                    {{ __('students.cancel') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Return Lending Modal -->
    <div id="return-lending-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                            {{ __('students.return_item') }}
                        </h3>

                        <form id="return-lending-form" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label for="return_comment" class="block text-sm font-medium text-gray-700">{{ __('students.return_comment') }}</label>
                                <textarea name="return_comment" id="return_comment" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="{{ __('students.return_comment_placeholder') }}"></textarea>
                            </div>

                            <div class="flex justify-end mt-4 space-x-3">
                                <button
                                    type="button"
                                    class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                    onclick="document.getElementById('return-lending-modal').classList.add('hidden')"
                                >
                                    {{ __('students.cancel') }}
                                </button>
                                <button
                                    type="submit"
                                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                >
                                    {{ __('students.confirm_return') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openReturnLendingModal(uuid) {
            document.getElementById('return-lending-form').action = '/lendings/' + uuid + '/return';
            document.getElementById('return_comment').value = '';
            document.getElementById('return-lending-modal').classList.remove('hidden');
        }

        function confirmDeleteGuardian(uuid) {
            const form = document.getElementById('delete-guardian-form');
            form.action = "{{ route('students.show', $student->uuid) }}/guardians/" + uuid;
            document.getElementById('delete-guardian-modal').classList.remove('hidden');
        }

        function confirmDeleteAgreement(uuid) {
            const form = document.getElementById('delete-teaching-agreement-form');
            form.action = "{{ route('teaching-agreements.destroy', '__placeholder__') }}".replace('__placeholder__', uuid);
            document.getElementById('delete-teaching-agreement-modal').classList.remove('hidden');
        }

        function openEditGuardianModal(uuid) {
            @if(isset($guardians))
                @foreach($guardians as $guardian)
                    if ("{{ $guardian->uuid }}" === uuid) {
                        document.getElementById('edit_guardian_name').value = "{{ $guardian->name }}";
                        document.getElementById('edit_guardian_email').value = "{{ $guardian->email }}";
                        document.getElementById('edit_guardian_phone').value = "{{ $guardian->phone }}";
                        document.getElementById('edit_guardian_street').value = "{{ $guardian->street }}";
                        document.getElementById('edit_guardian_zipcode').value = "{{ $guardian->zipcode }}";
                        document.getElementById('edit_guardian_city').value = "{{ $guardian->city }}";
                        document.getElementById('edit_guardian_countryCode').value = "{{ $guardian->countryCode }}";
                        document.getElementById('edit-guardian-form').action = "{{ route('students.show', $student->uuid) }}/guardians/" + uuid;
                    }
                @endforeach
            @endif

            document.getElementById('edit-guardian-modal').classList.remove('hidden');
        }

        function openEditAgreementModal(uuid) {
            @if(isset($teachingAgreements))
                @foreach($teachingAgreements as $agreement)
                    if ("{{ $agreement->uuid }}" === uuid) {
                        document.getElementById('edit_title').value = "{{ $agreement->title }}";
                        document.getElementById('edit_start_date').value = "{{ $agreement->start_date->format('Y-m-d') }}";
                        document.getElementById('edit_end_date').value = "{{ $agreement->end_date->format('Y-m-d') }}";
                        document.getElementById('edit_interval').value = "{{ $agreement->interval }}";
                        document.getElementById('edit_weekday').value = "{{ $agreement->weekday }}";
                        document.getElementById('edit_time').value = "{{ \Carbon\Carbon::parse($agreement->time)->format('H:i') }}";
                        document.getElementById('edit_duration').value = "{{ $agreement->duration }}";
                        document.getElementById('edit-teaching-agreement-form').action = "{{ route('teaching-agreements.update', $agreement->uuid) }}";
                    }
                @endforeach
            @endif

            document.getElementById('edit-teaching-agreement-modal').classList.remove('hidden');
        }
    </script>
</x-app-layout>
