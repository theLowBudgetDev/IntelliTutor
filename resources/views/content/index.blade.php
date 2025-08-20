@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-semibold">Learning Materials</h2>
            @if (auth()->user()->isTeacher())
                <a href="{{ route('content.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Upload New Content</a>
            @endif
        </div>

        @if ($contents->isEmpty())
            <p>No content available yet.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($contents as $content)
                    <a href="{{ route('content.show', $content->id) }}" class="block p-4 bg-gray-50 dark:bg-gray-700 rounded-lg shadow hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                        <h3 class="text-lg font-medium">{{ $content->title }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $content->description }}</p>
                        <p class="text-xs mt-2">Uploaded by: {{ $content->creator?->name ?? 'Unknown' }}</p>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection