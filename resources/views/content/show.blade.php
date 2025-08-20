@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 space-y-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">{{ $content->title }}</h1>
            @if(auth()->check() && auth()->user()->isTeacher() && $content->created_by === auth()->id())
                <div class="space-x-2">
                    <a href="{{ route('content.edit', $content->id) }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Edit</a>
                    <form action="{{ route('content.destroy', $content->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this content?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Delete</button>
                    </form>
                </div>
            @endif
        </div>
        <p>{{ $content->description }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-400">Uploaded by: {{ $content->creator?->name ?? 'Unknown' }}</p>

        <!-- Display Materials -->
        @php
            $filePaths = is_array($content->file_paths) ? $content->file_paths : json_decode($content->file_paths ?? '[]', true);
        @endphp
        @if(!empty($filePaths))
            <div>
                <h3 class="text-lg font-semibold">Materials</h3>
                <div class="space-y-4">
                    @foreach($filePaths as $path)
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ basename($path) }}</p>
                            @if(preg_match('/\.(mp4|webm|ogg)$/i', $path))
                                <video controls class="w-full max-w-lg">
                                    <source src="{{ Storage::url($path) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @elseif(preg_match('/\.(jpg|jpeg|png|gif)$/i', $path))
                                <a href="{{ Storage::url($path) }}" class="text-indigo-600 hover:underline" target="_blank">View Image</a>
                            @else
                                <a href="{{ Storage::url($path) }}" class="text-indigo-600 hover:underline" target="_blank">View File</a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Quiz and Progress Section -->
        @if($quizData)
            @if($userProgress && $userProgress->quiz_score !== null)
                <div class="mt-4">
                    <h3 class="text-lg font-semibold">Your Progress</h3>
                    <p class="mt-2">Your Score: {{ $userProgress->quiz_score }}%</p>
                    @if(session('explanations'))
                        <div class="mt-4">
                            <h4 class="text-md font-semibold">Explanations for Incorrect Answers:</h4>
                            <div class="grid grid-cols-1 gap-4 mt-2">
                                @foreach(session('explanations') as $question => $explanation)
                                    <div class="p-4 bg-indigo-100 dark:bg-indigo-900 rounded-lg shadow">
                                        <h5 class="text-sm font-medium text-indigo-800 dark:text-indigo-200">{{ $question }}</h5>
                                        <p class="text-sm text-indigo-800 dark:text-indigo-200">{{ $explanation }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <div class="mt-4">
                    <h3 class="text-lg font-semibold">Quiz</h3>
                    <form action="{{ route('content.submitQuiz', $content->id) }}" method="POST">
                        @csrf
                        @foreach($quizData as $index => $question)
                            <div class="mb-4">
                                <p>{{ $question['question'] }}</p>
                                @php
                                    $options = array_values($question['options']); // Get options as a numeric array
                                @endphp
                                @foreach($options as $optionIndex => $option)
                                    <div>
                                        <input type="radio" id="answer_{{ $index }}_{{ $optionIndex }}" name="answers[{{ $index }}]" value="{{ $option }}" required>
                                        <label for="answer_{{ $index }}_{{ $optionIndex }}">{{ $option }}</label>
                                    </div>
                                @endforeach
                                @error('answers.' . $index)
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Submit Quiz</button>
                    </form>
                </div>
            @endif
        @else
            <p class="mt-4">No quiz available for this course.</p>
        @endif
    </div>
</div>
@endsection