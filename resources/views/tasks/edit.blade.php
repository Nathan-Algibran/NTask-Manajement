@extends('layouts.app')
@section('title', 'Edit Task')
@section('page_title', 'Edit Task')

@section('content')
<form method="POST" action="{{ route('tasks.update', $task) }}" class="bg-white p-6 rounded-xl shadow max-w-lg">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Title</label>
        <input type="text" name="title" class="border rounded w-full p-2" value="{{ $task->title }}" required>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Description</label>
        <textarea name="description" class="border rounded w-full p-2">{{ $task->description }}</textarea>
    </div>

    <div class="mb-4 flex gap-4">
        <div>
            <label class="block text-gray-700 mb-1">Priority</label>
            <select name="priority" class="border rounded w-full p-2">
                <option value="low" {{ $task->priority=='low'?'selected':'' }}>Low</option>
                <option value="medium" {{ $task->priority=='medium'?'selected':'' }}>Medium</option>
                <option value="high" {{ $task->priority=='high'?'selected':'' }}>High</option>
            </select>
        </div>
        <div>
            <label class="block text-gray-700 mb-1">Status</label>
            <select name="status" class="border rounded w-full p-2">
                <option value="todo" {{ $task->status=='todo'?'selected':'' }}>To Do</option>
                <option value="in_progress" {{ $task->status=='in_progress'?'selected':'' }}>In Progress</option>
                <option value="done" {{ $task->status=='done'?'selected':'' }}>Done</option>
            </select>
        </div>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Due Date</label>
        <input type="datetime-local" name="due_date" class="border rounded w-full p-2" value="{{ $task->due_date ? $task->due_date->format('Y-m-d\TH:i') : '' }}">
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update Task</button>
</form>
@endsection
