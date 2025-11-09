@extends('layouts.app')
@section('title', 'Tasks')
@section('page_title', 'Tasks')

@section('content')
<div class="flex justify-between items-center mb-4">
    {{-- FILTER FORM --}}
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search..." 
               class="border rounded px-3 py-2 w-40 md:w-56">

        <select name="priority" class="border rounded px-3 py-2">
            <option value="">Priority</option>
            <option value="high" {{ request('priority')=='high'?'selected':'' }}>High</option>
            <option value="medium" {{ request('priority')=='medium'?'selected':'' }}>Medium</option>
            <option value="low" {{ request('priority')=='low'?'selected':'' }}>Low</option>
        </select>

        <select name="status" class="border rounded px-3 py-2">
            <option value="">Status</option>
            <option value="todo" {{ request('status')=='todo'?'selected':'' }}>To Do</option>
            <option value="in_progress" {{ request('status')=='in_progress'?'selected':'' }}>In Progress</option>
            <option value="done" {{ request('status')=='done'?'selected':'' }}>Done</option>
        </select>

        <button class="bg-gray-200 px-3 py-2 rounded hover:bg-gray-300 transition">Filter</button>
    </form>

    <a href="{{ route('tasks.create') }}" 
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">+ New Task</a>
</div>

{{-- TASK TABLE --}}
<div class="overflow-x-auto">
    <table class="w-full bg-white shadow rounded-lg border border-gray-100">
        <thead class="bg-gray-100 text-gray-600 uppercase text-sm">
            <tr>
                <th class="p-3 text-left">Title</th>
                <th class="p-3 text-left">Priority</th>
                <th class="p-3 text-left">Deadline</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tasks as $task)
                <tr class="border-t hover:bg-gray-50 transition">
                    <td class="p-3 font-medium text-gray-800">{{ $task->title }}</td>

                    {{-- PRIORITY --}}
                    <td class="p-3">
                        @php
                            $priorityColors = [
                                'high' => 'bg-red-100 text-red-700',
                                'medium' => 'bg-yellow-100 text-yellow-700',
                                'low' => 'bg-green-100 text-green-700'
                            ];
                        @endphp
                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $priorityColors[$task->priority] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ ucfirst($task->priority) }}
                        </span>
                    </td>

                    {{-- DEADLINE --}}
                    <td class="p-3 text-gray-700">
                        {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d M Y H:i') : '-' }}
                    </td>

                    {{-- STATUS --}}
                    <td class="p-3">
                        @php
                            $statusColors = [
                                'todo' => 'bg-gray-200 text-gray-700',
                                'in_progress' => 'bg-blue-100 text-blue-700',
                                'done' => 'bg-green-100 text-green-700'
                            ];
                        @endphp
                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusColors[$task->status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ str_replace('_',' ', ucfirst($task->status)) }}
                        </span>
                    </td>

                    {{-- ACTION BUTTONS --}}
                    <td class="p-3 text-center">
                        <a href="{{ route('tasks.edit', $task) }}" 
                           class="text-blue-600 hover:underline font-medium">Edit</a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" 
                                    class="text-red-600 hover:underline font-medium ml-2"
                                    onclick="return confirm('Hapus task ini?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-6 text-gray-400">Belum ada task.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- PAGINATION --}}
<div class="mt-4">
    {{ $tasks->withQueryString()->links() }}
</div>
@endsection
