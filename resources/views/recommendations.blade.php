@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6">
        <h2 class="text-2xl font-semibold mb-4">Recommended Learning Path</h2>
        @if (empty($recommendations))
            <p>No recommendations available. Keep learning to get personalized suggestions!</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($recommendations as $recommendation)
                    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg shadow">
                        <h3 class="text-lg font-medium">{{ str_replace('**', '', $recommendation['title']) }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $recommendation['description'] }}</p>
                        @if ($recommendation['file_path'])
                            <a href="{{ Storage::url($recommendation['file_path']) }}" class="text-indigo-600 hover:text-indigo-800" target="_blank">View File</a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection