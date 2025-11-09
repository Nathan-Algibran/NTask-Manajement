@extends('layouts.app')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <!-- Task Summary -->
    <div class="bg-white rounded-xl shadow p-5">
        <h3 class="font-semibold mb-2 text-gray-600">Task Summary</h3>
        <p class="text-sm text-gray-500">Total: {{ $totalTasks }}</p>
        <div class="flex justify-between mt-3">
            <span class="text-blue-600">To Do: {{ $todoTasks }}</span>
            <span class="text-yellow-600">In Progress: {{ $inProgressTasks }}</span>
            <span class="text-green-600">Done: {{ $doneTasks }}</span>
        </div>
    </div>

    <!-- Finance Summary -->
    <div class="bg-white rounded-xl shadow p-5 md:col-span-2">
        <h3 class="font-semibold mb-2 text-gray-600">
            Finance Summary ({{ now()->format('F Y') }})
        </h3>
        <div class="flex justify-between items-center">
            <div>
                <p class="text-green-600 font-semibold">
                    Income: Rp {{ number_format($totalIncome, 0, ',', '.') }}
                </p>
                <p class="text-red-600 font-semibold">
                    Expense: Rp {{ number_format($totalExpense, 0, ',', '.') }}
                </p>
            </div>
            <div class="text-xl font-bold {{ $balance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                Balance: Rp {{ number_format($balance, 0, ',', '.') }}
            </div>
        </div>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-6">
    <!-- Recent Tasks -->
    <div class="bg-white p-5 rounded-xl shadow">
        <h4 class="text-lg font-semibold mb-3 text-gray-700">Recent Tasks</h4>
        <ul class="space-y-2">
            @forelse(auth()->user()->tasks()->latest()->take(5)->get() as $task)
                <li class="border-b pb-2">
                    <span class="font-medium">{{ $task->title }}</span>
                    <span class="text-sm text-gray-500">({{ ucfirst($task->priority) }})</span>
                    <p class="text-xs text-gray-400">
                        {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d M Y') : '-' }}
                    </p>
                </li>
            @empty
                <p class="text-gray-400 text-sm">Belum ada task.</p>
            @endforelse
        </ul>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-white p-5 rounded-xl shadow">
        <h4 class="text-lg font-semibold mb-3 text-gray-700">Recent Transactions</h4>
        <ul class="space-y-2">
            @forelse(auth()->user()->finances()->latest()->take(5)->get() as $f)
                <li class="flex justify-between border-b pb-2">
                    <span>{{ $f->category ?? '-' }}</span>
                    <span class="{{ $f->type == 'income' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $f->type == 'income' ? '+' : '-' }}Rp {{ number_format($f->amount, 0, ',', '.') }}
                    </span>
                </li>
            @empty
                <p class="text-gray-400 text-sm">Belum ada transaksi.</p>
            @endforelse
        </ul>
    </div>
</div>
@endsection
