<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SITS') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Custom CSS for animations and effects */
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .animated-bg {
            background: linear-gradient(270deg, #6b46c1, #ed64a6, #4c51bf, #ed8936);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }
        .fade-in {
            animation: fadeIn 1.5s ease-in-out;
        }
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .spin {
            animation: spin 4s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="antialiased min-h-screen flex items-center justify-center animated-bg relative overflow-hidden">
    <!-- Subtle background particles (optional, using simple CSS) -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute w-2 h-2 bg-white rounded-full top-1/4 left-1/3 animate-pulse"></div>
        <div class="absolute w-3 h-3 bg-indigo-300 rounded-full top-1/2 right-1/4 animate-pulse delay-1000"></div>
        <div class="absolute w-1 h-1 bg-white rounded-full bottom-1/4 left-1/2 animate-pulse delay-2000"></div>
    </div>

    <div class="max-w-2xl w-full bg-white dark:bg-gray-800 shadow-2xl rounded-2xl p-8 text-center relative z-10 fade-in transform transition-all duration-500 hover:shadow-3xl">
        <!-- Animated Logo or Icon -->
        <div class="mb-6 flex justify-center">
            <svg class="w-16 h-16 text-indigo-600 spin" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
        </div>

        <h1 class="text-4xl md:text-5xl font-extrabold mb-4 bg-gradient-to-r from-indigo-600 to-pink-500 bg-clip-text text-transparent">Welcome to IntelliTutor</h1>
        <p class="text-lg md:text-xl mb-6 text-gray-600 dark:text-gray-300">Unlock your potential with a <span class="font-semibold text-indigo-600 dark:text-indigo-400">personalized</span> and <span class="font-semibold text-pink-600">intelligent</span> learning experience powered by AI.</p>

        <!-- Call-to-Action Buttons with Hover Effects -->
        <div class="flex flex-col md:flex-row justify-center gap-4">
            <a href="{{ route('login') }}" class="bg-gradient-to-r from-indigo-600 to-indigo-700 text-white px-6 py-3 rounded-lg font-medium hover:from-indigo-700 hover:to-indigo-800 transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg">Start Learning</a>
            <a href="{{ route('register') }}" class="bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-6 py-3 rounded-lg font-medium hover:bg-gray-300 dark:hover:bg-gray-600 transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg">Join Now</a>
        </div>

        <!-- Tagline or Additional Info -->
        <p class="mt-6 text-sm text-gray-500 dark:text-gray-400">Experience tailored lessons, real-time feedback, and progress tracking with IntelliTutor.</p>
    </div>

    <!-- Footer (Optional) -->
    <footer class="absolute bottom-4 text-center w-full text-gray-500 dark:text-gray-400 text-sm">
        &copy; {{ date('Y') }} IntelliTutor - Powered by Meta Llama-4
    </footer>
</body>
</html>