@extends('layouts.app')

@section('title', 'Task List')

@section('content')
    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold mb-4">Task List</h1>

        @if($tasks->isEmpty())
            <p class="text-gray-600 text-center py-8">No tasks yet. Create your first task!</p>
        @else
            <div class="space-y-4">
                @foreach($tasks as $task)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg {{ $task->is_completed ? 'opacity-75' : '' }}">
                        <div class="flex items-center space-x-4 flex-1">
                            <form action="{{ route('tasks.toggle-complete', $task) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="focus:outline-none">
                                    @if($task->is_completed)
                                        <span class="text-green-600">✓</span>
                                    @else
                                        <span class="text-gray-400 border border-gray-400 rounded-full w-5 h-5 inline-block"></span>
                                    @endif
                                </button>
                            </form>
                            
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold {{ $task->is_completed ? 'line-through text-gray-500' : '' }}">
                                    {{ $task->title }}
                                </h3>
                                @if($task->description)
                                    <p class="text-gray-600 text-sm mt-1">{{ $task->description }}</p>
                                @endif
                                <p class="text-xs text-gray-400 mt-2">Created: {{ $task->created_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        <div class="flex space-x-2">
                            <a href="{{ route('tasks.show', $task) }}" class="text-blue-500 hover:text-blue-700">View</a>
                            <a href="{{ route('tasks.edit', $task) }}" class="text-yellow-500 hover:text-yellow-700">Edit</a>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection