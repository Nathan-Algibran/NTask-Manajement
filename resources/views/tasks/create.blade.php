@extends('layouts.app')
@section('title', 'Add Task')
@section('page_title', 'Add New Task')

@section('content')
<form method="POST" action="{{ route('tasks.store') }}" class="bg-white p-6 rounded-xl shadow max-w-lg">
    @csrf

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Title</label>
        <input type="text" name="title" class="border rounded w-full p-2" required>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Description</label>
        <textarea name="description" class="border rounded w-full p-2"></textarea>
    </div>

    <div class="mb-4 flex gap-4">
        <div>
            <label class="block text-gray-700 mb-1">Priority</label>
            <select name="priority" class="border rounded w-full p-2">
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
            </select>
        </div>
        <div>
            <label class="block text-gray-700 mb-1">Status</label>
            <select name="status" class="border rounded w-full p-2">
                <option value="todo">To Do</option>
                <option value="in_progress">In Progress</option>
                <option value="done">Done</option>
            </select>
        </div>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Due Date</label>
        <input type="datetime-local" name="due_date" class="border rounded w-full p-2">
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Save Task</button>
</form>
@endsection
