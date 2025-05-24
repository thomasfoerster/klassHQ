<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('waitinglist.headline') }}
        </h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Waiting List URL Information -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-full">
                    <section>
                        <header>
                            <h2 class="text-lg font-medium text-gray-900">
                                {{ __('waitinglist.url_headline') }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-600">
                                {{ __('waitinglist.url_info') }}
                            </p>
                        </header>

                        <div class="mt-6 space-y-6">
                            @if($settings->waitinglist_active)
                                <div class="flex items-center gap-4">
                                    <input id="waiting-list-public-url" type="text" value="{{ $publicUrl }}" class="mt-1 block w-8/12 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" readonly />
                                    <button onclick="copyIt()" class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 text-xs">
                                        {{ __('waitinglist.copy_url') }}
                                    </button>
                                    <a href="{{ route('company.settings') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                                        {{ __('waitinglist.settings') }}
                                    </a>
                                </div>
                                <script>
                                    function copyIt(){
                                        // Get the input field
                                        var copyText = document.getElementById("waiting-list-public-url");
                                        // Select the text field
                                        copyText.select();
                                        copyText.setSelectionRange(0, 99999); // For mobile devices
                                        // Copy the text inside the text field
                                        navigator.clipboard.writeText(copyText.value);
                                        // Leave the input field after 2 seconds
                                        setTimeout(function() {
                                            copyText.blur();
                                        }, 1200);
                                        // unfocus the input field
                                    }
                                </script>
                            @else
                                <div class="flex items-center gap-4">
                                    <p class="text-sm text-red-600">
                                        {{ __('waitinglist.disabled_info') }}
                                    </p>
                                    <a href="{{ route('company.settings') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                                        {{ __('waitinglist.settings') }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    </section>
                </div>
            </div>

            <!-- Waiting List Entries -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-full">
                    <section>
                        <header>
                            <h2 class="text-lg font-medium text-gray-900">
                                {{ __('waitinglist.entries_headline') }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-600">
                                {{ __('waitinglist.entries_info') }}
                            </p>
                        </header>

                        <div class="mt-6">
                            @if($entries->isEmpty())
                                <p class="text-sm text-gray-600">
                                    {{ __('waitinglist.no_entries') }}
                                </p>
                            @else
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('waitinglist.name') }}
                                                </th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('waitinglist.teaching_lesson') }}
                                                </th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('waitinglist.contact') }}
                                                </th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('waitinglist.date') }}
                                                </th>
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                    {{ __('waitinglist.actions') }}
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($entries as $entry)
                                                <tr>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                        {{ $entry->name }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        {{ $entry->teaching_lesson }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        {{ $entry->email }}<br>
                                                        {{ $entry->phone }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        {{ $entry->created_at->format('d.m.Y H:i') }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        <a href="{{ route('waiting-list.show', $entry) }}" class="text-indigo-600 hover:text-indigo-900">
                                                            {{ __('waitinglist.view') }}
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
