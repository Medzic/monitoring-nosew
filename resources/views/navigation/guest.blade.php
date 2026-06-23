<nav class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <div class="shrink-0">
                    <a href="{{ url('/') }}">
                        <x-application-mark class="block h-9 w-auto" />
                    </a>
                </div>
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex ms-6">
                    <x-nav-link href="{{ url('/') }}" :active="request()->routeIs('/')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link href="{{ route('history') }}" :active="request()->routeIs('history')">
                        {{ __('History') }}
                    </x-nav-link>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <a href="{{ route('login') }}" class="text-sm text-gray-600 dark:text-gray-200 hover:underline">{{ __('Log in') }}</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="text-sm text-gray-600 dark:text-gray-200 hover:underline">{{ __('Register') }}</a>
                @endif
            </div>
        </div>
    </div>
</nav>
