@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6">
        <h2 class="text-2xl font-semibold mb-4">Welcome, {{ auth()->user()->name }}!</h2>
        <p class="mb-4">Role: {{ auth()->user()->isTeacher() ? 'Teacher' : 'Student' }}</p>

        <div class="mb-6">
            <a href="{{ route('recommendations') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">View Recommended Content</a>
        </div>

        <h3 class="text-xl font-semibold mb-2">Your Progress</h3>
        @if ($progress->isEmpty())
            <p>No progress recorded yet. Start learning to track your progress!</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Course</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Quiz Score</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Completed At</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($progress as $entry)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $entry->content?->title ?? 'Unknown Course' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $entry->quiz_score ?? 'N/A' }}%</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $entry->completed_at ? $entry->completed_at->format('Y-m-d H:i') : 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection