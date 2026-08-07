<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('timetable.headline') }}
            </h2>
            <div class="flex space-x-4">
                <a href="{{ route('timetable', ['week_offset' => $weekOffset - 1]) }}" class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    {{ __('dashboard.week_back') }}
                </a>
                @if(!$currentWeek)
                <a href="{{ route('timetable') }}" class="px-4 py-2 bg-teal-600 text-white rounded-md hover:bg-teal-600">
                    {{ __('dashboard.show_current_week') }}
                </a>
                @endif
                <a href="{{ route('timetable', ['week_offset' => $weekOffset + 1]) }}" class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                    {{ __('dashboard.week_forward') }}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <!-- Week header -->
                    <div class="text-center mb-4">
                        <h3 class="text-lg font-medium text-gray-700">
                            {{ $startOfWeek->locale(app()->getLocale())->isoFormat('D. MMMM') }} - {{ $endOfWeek->locale(app()->getLocale())->isoFormat('D. MMMM YYYY') }}
                        </h3>
                    </div>

                    <!-- Timetable grid -->
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse min-w-[800px]">
                            <thead>
                                <tr>
                                    <th class="w-16 p-2 border bg-gray-50 text-xs text-gray-500"></th>
                                    @foreach($days as $day)
                                        <th class="p-2 border text-center {{ $day['isToday'] ? 'bg-teal-50' : 'bg-gray-50' }}">
                                            <div class="text-sm font-medium {{ $day['isToday'] ? 'text-teal-600' : 'text-gray-700' }}">
                                                {{ __('timetable.' . $day['name']) }}
                                            </div>
                                            <div class="text-xs {{ $day['isToday'] ? 'text-teal-600' : 'text-gray-500' }}">
                                                {{ $day['date']->format('d.m.') }}
                                            </div>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($timeSlots as $timeSlot)
                                    @php $hour = (int) substr($timeSlot, 0, 2); @endphp
                                    <tr>
                                        <td class="p-2 border bg-gray-50 text-xs text-gray-500 text-center font-medium">
                                            {{ $timeSlot }}
                                        </td>
                                        @foreach($days as $dayIndex => $day)
                                            @php 
                                                $slotKey = $dayIndex . '-' . $hour;
                                                $slotItems = $slots[$slotKey] ?? [];
                                            @endphp
                                            <td class="border p-1 h-16 align-top {{ $day['isToday'] ? 'bg-teal-50/30' : '' }}">
                                                @if(count($slotItems) > 0)
                                                    @foreach($slotItems as $item)
                                                        <a href="{{ route('students.show', $item['student']->uuid) }}" 
                                                           class="block p-1.5 mb-1 rounded text-xs bg-teal-100 hover:bg-teal-200 border-l-4 border-teal-500 transition-colors">
                                                            <div class="font-medium text-teal-800 truncate">
                                                                {{ $item['student']->name }}
                                                            </div>
                                                            <div class="text-teal-600 text-[10px]">
                                                                {{ $item['time'] }} · {{ $item['duration'] }}min
                                                            </div>
                                                        </a>
                                                    @endforeach
                                                @else
                                                    <div class="h-full w-full"></div>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Legend -->
                    <div class="mt-6 flex items-center gap-6 text-sm text-gray-600">
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 bg-teal-100 border-l-4 border-teal-500 rounded"></div>
                            <span>{{ __('timetable.booked') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 bg-white border border-gray-200 rounded"></div>
                            <span>{{ __('timetable.free') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

