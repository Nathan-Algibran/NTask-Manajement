@extends('layouts.app')
@section('title', 'Riwayat Keuangan')

@section('content')
<div class="p-6 bg-white rounded shadow">
    <h2 class="text-xl font-bold mb-4">Riwayat Keuangan</h2>

    @forelse ($histories as $month => $items)
        <div class="mb-6 border-b pb-4">
            <h3 class="font-semibold text-lg text-blue-700 mb-2">{{ $month }}</h3>
            <table class="w-full text-sm border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2 text-left">Tanggal</th>
                        <th class="p-2 text-left">Tipe</th>
                        <th class="p-2 text-left">Deskripsi</th>
                        <th class="p-2 text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr class="border-t">
                            <td class="p-2">{{ $item->date }}</td>
                            <td class="p-2 capitalize {{ $item->type == 'income' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $item->type }}
                            </td>
                            <td class="p-2">{{ $item->description }}</td>
                            <td class="p-2 text-right">Rp{{ number_format($item->amount, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @empty
        <p class="text-gray-500">Belum ada riwayat keuangan.</p>
    @endforelse
</div>
@endsection
