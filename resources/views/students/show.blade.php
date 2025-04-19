<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h1 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $student->name }}
            </h1>
            <a href="{{ route('students') }}" class="px-4 py-2 bg-gray-200 rounded-md text-gray-700 hover:bg-gray-300">
                &larr; Back to Students
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Student Information Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Contact Information</h3>
                            <p class="mt-1">Email: {{ $student->email }}</p>
                            <p class="mt-1">Phone: {{ $student->phone }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Address</h3>
                            <p class="mt-1">{{ $student->street }}</p>
                            <p class="mt-1">{{ $student->zipcode }} {{ $student->city }}</p>
                            <p class="mt-1">{{ $student->countryCode }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Student ID</h3>
                            <p class="mt-1">UUID: {{ $student->uuid }}</p>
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
                            <h2 class="text-lg font-semibold mb-4">Attendance & Progress Tracking</h2>
                            
                            <!-- Attendance Form -->
                            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                                <h3 class="text-md font-medium mb-3">Record New Attendance</h3>
                                <form class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                    <div>
                                        <label for="date" class="block text-sm font-medium text-gray-700">Date</label>
                                        <input type="date" id="date" name="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    </div>
                                    <div>
                                        <label for="time" class="block text-sm font-medium text-gray-700">Time</label>
                                        <input type="time" id="time" name="time" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    </div>
                                    <div>
                                        <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                                        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                            <option value="attended">Attended</option>
                                            <option value="canceled">Canceled</option>
                                            <option value="unexcused">Unexcused</option>
                                        </select>
                                    </div>
                                    <div class="md:col-span-2 lg:col-span-4">
                                        <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                                        <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                                    </div>
                                    <div>
                                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                            Save Record
                                        </button>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Attendance Records -->
                            <h3 class="text-md font-medium mb-3">Attendance History</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($attendanceRecords as $record)
                                            <tr class="{{ $record['status'] === 'attended' ? 'bg-green-50' : ($record['status'] === 'unexcused' ? 'bg-red-50' : 'bg-yellow-50') }}">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $record['date'] }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $record['time'] }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $record['status'] === 'attended' ? 'bg-green-100 text-green-800' : ($record['status'] === 'unexcused' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                        {{ ucfirst($record['status']) }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-sm">{{ $record['notes'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column (1/3) - Guardians -->
                <div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h2 class="text-lg font-semibold mb-4">Guardians</h2>
                            
                            @if($guardians->count() > 0)
                                @foreach($guardians as $guardian)
                                    <div class="mb-4 p-4 border border-gray-200 rounded-lg">
                                        <h3 class="font-medium">{{ $guardian->name }}</h3>
                                        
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
                                                {{ $guardian->countryCode }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p>No guardians registered for this student.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
