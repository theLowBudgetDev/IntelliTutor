@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6">
        <h2 class="text-2xl font-semibold mb-4">Edit Content</h2>
        <form method="POST" action="{{ route('content.update', $content->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title', $content->title) }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                @error('title')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium">Description</label>
                <textarea name="description" id="description" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('description', $content->description) }}</textarea>
            </div>
            <div class="mb-4">
                <label for="files" class="block text-sm font-medium">New Files (PDF, Image, Video - Select multiple)</label>
                <input type="file" name="files[]" id="files" multiple class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                @error('files.*')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-sm text-gray-600 mt-2">Current files: 
                    @if($content->file_paths && count($content->file_paths) > 0)
                        {{ implode(', ', array_map('basename', $content->file_paths)) }}
                    @else
                        None
                    @endif
                </p>
            </div>
            <div class="mb-4">
                <label for="quiz_data" class="block text-sm font-medium">Quiz (JSON Format: [{"question": "", "options": [], "correct_answer": ""}])</label>
                <textarea name="quiz_data" id="quiz_data" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('quiz_data', $content->quiz_data) }}</textarea>
                @error('quiz_data')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update Content</button>
        </form>
    </div>
</div>
@endsection