<div class="sm:fixed sm:top-12 sm:right-0 p-6 text-end z-20">
    <div class="flex items-center">
        <div class="mr-4">
            <x-language-switcher />
        </div>
        <div>
        @auth
            <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-gray-900 focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500" wire:navigate>Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900 focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500" wire:navigate>Login</a>

            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="ms-4 font-semibold text-gray-600 hover:text-gray-900 focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500" wire:navigate>{{ __('messages.register') }}</a>
            @endif
        @endauth
        </div>
    </div>
</div>
