<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $month = $request->input('month', now()->format('Y-m'));
        [$year, $m] = explode('-', $month);

        $finances = $user->finances()
            ->whereYear('date', $year)
            ->whereMonth('date', $m)
            ->orderBy('date', 'desc')
            ->paginate(10);

        $totalIncome = $user->finances()
            ->where('type', 'income')
            ->whereYear('date', $year)
            ->whereMonth('date', $m)
            ->sum('amount');

        $totalExpense = $user->finances()
            ->where('type', 'expense')
            ->whereYear('date', $year)
            ->whereMonth('date', $m)
            ->sum('amount');

        $balance = $totalIncome - $totalExpense;

        return view('finances.index', compact(
            'finances',
            'totalIncome',
            'totalExpense',
            'balance',
            'month'
        ));
    }

    public function create()
    {
        return view('finances.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:255',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $request->user()->finances()->create($data);

        return redirect()->route('finances.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function destroy(Finance $finance)
    {
        $this->authorize('delete', $finance);
        $finance->delete();

        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    /**
     * Reset semua income & expense bulan ini
     */
    public function resetMonth(Request $request)
    {
        $user = $request->user();
        $now = now();
        $year = $now->year;
        $month = $now->month;

        $deleted = $user->finances()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->delete();

        return redirect()
            ->route('finances.index')
            ->with('success', "Semua transaksi bulan ini berhasil direset. ($deleted dihapus)");
    }
}
