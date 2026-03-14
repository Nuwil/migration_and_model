@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-start mb-4">
            <h1 class="text-2xl font-bold">{{ $task->title }}</h1>
            <span class="px-3 py-1 text-sm rounded-full {{ $task->is_completed ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                {{ $task->is_completed ? 'Completed' : 'Pending' }}
            </span>
        </div>

        @if($task->description)
            <div class="mb-6">
                <h2 class="text-lg font-semibold mb-2">Description</h2>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $task->description }}</p>
            </div>
        @endif

        <div class="mb-6 text-sm text-gray-500">
            <p>Created: {{ $task->created_at->format('F j, Y g:i A') }}</p>
            <p>Last Updated: {{ $task->updated_at->format('F j, Y g:i A') }}</p>
        </div>

        <div class="flex space-x-4">
            <a href="{{ route('tasks.edit', $task) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                Edit Task
            </a>
            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Are you sure you want to delete this task?')">
                    Delete Task
                </button>
            </form>
            <a href="{{ route('tasks.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back to List
            </a>
        </div>
    </div>
@endsection