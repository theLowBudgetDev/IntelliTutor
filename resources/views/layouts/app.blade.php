<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ auth()->user()->theme_preference ?? 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SITS') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
    <div class="min-h-screen">
        <nav class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo on the left -->
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('dashboard') }}" class="text-xl font-bold">IntelliTutor</a>
                    </div>
                    <!-- Desktop navigation links (hidden on mobile) -->
                    <div class="hidden sm:flex sm:items-center sm:justify-center sm:space-x-8 flex-1">
                        <a href="{{ route('dashboard') }}" class="border-b-2 {{ Route::is('dashboard') ? 'border-indigo-500' : 'border-transparent' }} px-1 pt-1 text-sm font-medium">Dashboard</a>
                        <a href="{{ route('content.index') }}" class="border-b-2 {{ Route::is('content.*') ? 'border-indigo-500' : 'border-transparent' }} px-1 pt-1 text-sm font-medium">Content</a>
                        <a href="{{ route('tutor.index') }}" class="border-b-2 {{ Route::is('tutor.*') ? 'border-indigo-500' : 'border-transparent' }} px-1 pt-1 text-sm font-medium">Tutor</a>
                        <a href="{{ route('recommendations') }}" class="border-b-2 {{ Route::is('recommendations') ? 'border-indigo-500' : 'border-transparent' }} px-1 pt-1 text-sm font-medium">Recommendations</a>
                    </div>
                    <!-- Hamburger menu button on mobile (aligned to the right) -->
                    <div class="sm:hidden flex items-center">
                        <button type="button" class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white focus:outline-none" id="mobile-menu-button">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                            </svg>
                        </button>
                    </div>
                    <!-- Desktop user dropdown -->
                    <div class="hidden sm:flex sm:items-center relative ml-3">
                        <button type="button" class="flex items-center text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white" id="user-menu" aria-haspopup="true">
                            {{ auth()->user()->name }}
                            <svg class="ml-1 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="hidden origin-top-right absolute right-0 top-10 w-48 rounded-md shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5 z-10" role="menu" aria-orientation="vertical" aria-labelledby="user-menu" id="user-menu-items">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Profile</a>
                            <form action="{{ route('toggle-theme') }}" method="POST" class="block w-full text-left">
                                @csrf
                                <button type="submit" class="w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700" id="theme-toggle">
                                    <span class="sr-only">Toggle Theme</span>
                                    @if (auth()->user()->theme_preference === 'light')
                                        <svg class="h-5 w-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg> Light
                                    @else
                                        <svg class="h-5 w-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg> Dark
                                    @endif
                                </button>
                            </form>
                            <form method="POST" action="{{ route('logout') }}" class="block w-full text-left">
                                @csrf
                                <button type="submit" class="w-full px-4 py-2 text-sm text-red-600 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-red-800">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile menu (includes nav links, theme toggle, and logout) -->
            <div class="sm:hidden hidden" id="mobile-menu">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="{{ route('dashboard') }}" class="block border-l-4 {{ Route::is('dashboard') ? 'border-indigo-500 bg-indigo-50 dark:bg-gray-700' : 'border-transparent' }} px-3 py-2 text-sm font-medium">Dashboard</a>
                    <a href="{{ route('content.index') }}" class="block border-l-4 {{ Route::is('content.*') ? 'border-indigo-500 bg-indigo-50 dark:bg-gray-700' : 'border-transparent' }} px-3 py-2 text-sm font-medium">Content</a>
                    <a href="{{ route('tutor.index') }}" class="block border-l-4 {{ Route::is('tutor.*') ? 'border-indigo-500 bg-indigo-50 dark:bg-gray-700' : 'border-transparent' }} px-3 py-2 text-sm font-medium">Tutor</a>
                    <a href="{{ route('recommendations') }}" class="block border-l-4 {{ Route::is('recommendations') ? 'border-indigo-500 bg-indigo-50 dark:bg-gray-700' : 'border-transparent' }} px-3 py-2 text-sm font-medium">Recommendations</a>
                    <a href="{{ route('profile.edit') }}" class="block border-l-4 {{ Route::is('profile.edit') ? 'border-indigo-500 bg-indigo-50 dark:bg-gray-700' : 'border-transparent' }} px-3 py-2 text-sm font-medium">Profile</a>
                    <div class="border-t border-gray-200 dark:border-gray-700 pt-2">
                        <!-- Theme toggle aligned to the left like other nav links -->
                        <form action="{{ route('toggle-theme') }}" method="POST" class="block w-full text-left">
                            @csrf
                            <button type="submit" class="w-full border-l-4 border-transparent px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700" id="mobile-theme-toggle">
                                <span class="sr-only">Toggle Theme</span>
                                @if (auth()->user()->theme_preference === 'light')
                                    <svg class="h-5 w-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg> Light
                                @else
                                    <svg class="h-5 w-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg> Dark
                                @endif
                            </button>
                        </form>
                        <!-- Logout button aligned to the left like other nav links -->
                        <form method="POST" action="{{ route('logout') }}" class="block w-full text-left">
                            @csrf
                            <button type="submit" class="w-full border-l-4 border-transparent px-3 py-2 text-sm text-red-600 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-red-800">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <main class="py-10">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 dark:bg-green-800 text-green-800 dark:text-green-200 rounded">
                        {{ session('success') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>

    @vite(['resources/js/app.js'])
    <script>
        // Toggle user dropdown on desktop view
        document.getElementById('user-menu').addEventListener('click', function(e) {
            e.stopPropagation();
            const menu = document.getElementById('user-menu-items');
            menu.classList.toggle('hidden');
        });

        // Hide user dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const menu = document.getElementById('user-menu-items');
            if (!document.getElementById('user-menu').contains(e.target)) {
                menu.classList.add('hidden');
            }
        });

        // Handle theme toggle for desktop view
        document.querySelector('#theme-toggle').addEventListener('click', function(e) {
            e.preventDefault();
            fetch('{{ route('toggle-theme') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                },
            }).then(response => response.json()).then(data => {
                if (data.success) {
                    const newTheme = data.theme === 'light' ? 'light' : 'dark';
                    document.documentElement.className = newTheme;
                    const button = document.querySelector('#theme-toggle');
                    const mobileButton = document.querySelector('#mobile-theme-toggle');
                    button.innerHTML = newTheme === 'light'
                        ? '<svg class="h-5 w-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg> Light'
                        : '<svg class="h-5 w-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg> Dark';
                    mobileButton.innerHTML = newTheme === 'light'
                        ? '<svg class="h-5 w-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg> Light'
                        : '<svg class="h-5 w-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg> Dark';
                }
            });
        });

        // Handle theme toggle for mobile view
        document.querySelector('#mobile-theme-toggle').addEventListener('click', function(e) {
            e.preventDefault();
            fetch('{{ route('toggle-theme') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                },
            }).then(response => response.json()).then(data => {
                if (data.success) {
                    const newTheme = data.theme === 'light' ? 'light' : 'dark';
                    document.documentElement.className = newTheme;
                    const button = document.querySelector('#theme-toggle');
                    const mobileButton = document.querySelector('#mobile-theme-toggle');
                    button.innerHTML = newTheme === 'light'
                        ? '<svg class="h-5 w-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg> Light'
                        : '<svg class="h-5 w-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg> Dark';
                    mobileButton.innerHTML = newTheme === 'light'
                        ? '<svg class="h-5 w-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg> Light'
                        : '<svg class="h-5 w-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg> Dark';
                }
            });
        });

        // Toggle mobile menu visibility
        document.getElementById('mobile-menu-button').addEventListener('click', function(e) {
            e.stopPropagation();
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Hide mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            const menu = document.getElementById('mobile-menu');
            if (!document.getElementById('mobile-menu-button').contains(e.target) && !menu.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });

        // Ensure the correct theme is applied on page load
        document.addEventListener('DOMContentLoaded', () => {
            const currentTheme = '{{ auth()->user()->theme_preference ?? 'light' }}';
            document.documentElement.className = currentTheme;
        });
    </script>
</body>
</html>