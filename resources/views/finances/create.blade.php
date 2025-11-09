@extends('layouts.app')
@section('title', 'Add Transaction')
@section('page_title', 'Add Transaction')

@section('content')
<form method="POST" action="{{ route('finances.store') }}" class="bg-white p-6 rounded-xl shadow max-w-lg">
    @csrf

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Date</label>
        <input type="date" name="date" class="border rounded w-full p-2" required>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Type</label>
        <select name="type" class="border rounded w-full p-2">
            <option value="income">Income</option>
            <option value="expense">Expense</option>
        </select>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Category</label>
        <input type="text" name="category" class="border rounded w-full p-2">
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Amount</label>
        <input type="number" name="amount" class="border rounded w-full p-2" required>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 mb-1">Notes</label>
        <textarea name="notes" class="border rounded w-full p-2"></textarea>
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Save</button>
</form>
@endsection
