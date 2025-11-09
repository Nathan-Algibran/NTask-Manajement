<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Task summary
        $totalTasks = $user->tasks()->count();
        $doneTasks = $user->tasks()->where('status', 'done')->count();
        $todoTasks = $user->tasks()->where('status', 'todo')->count();
        $inProgressTasks = $user->tasks()->where('status', 'in_progress')->count();

        // Finance summary (bulan ini)
        $year = now()->year;
        $month = now()->month;

        $totalIncome = $user->finances()
            ->where('type', 'income')
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->sum('amount');

        $totalExpense = $user->finances()
            ->where('type', 'expense')
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->sum('amount');

        $balance = $totalIncome - $totalExpense;

        return view('dashboard.index', compact(
            'totalTasks',
            'doneTasks',
            'todoTasks',
            'inProgressTasks',
            'totalIncome',
            'totalExpense',
            'balance'
        ));
    }
}
