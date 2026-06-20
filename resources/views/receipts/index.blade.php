@extends('layouts.app')
@if ($errors->any())
    <div class="bg-red-500 text-white p-4 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div class="bg-green-500 text-white p-4 rounded mb-4">
        {{ session('success') }}
    </div>
@endif
@section('content')
<div class="container mx-auto p-6">
    <div class="bg-white shadow-md rounded-lg p-6 mb-8">
        <h2 class="text-xl font-bold mb-4">Create New Receipt</h2>
        <form action="{{ route('receipts.store') }}" method="POST" class="grid grid-cols-2 gap-4">
            @csrf
            <div class="col-span-1">
                <label>Date</label>
                <input type="date" name="receipt_date" class="w-full border p-2 rounded" required>
            </div>
            <div class="col-span-1">
                <label>Received From</label>
                <input type="text" name="received_from" placeholder="Name of payer" class="w-full border p-2 rounded" required>
            </div>
            <div class="col-span-1">
                <label>Amount (Naira)</label>
                <input type="number" name="amount_naira" placeholder="e.g. 5000" class="w-full border p-2 rounded" required>
            </div>
            <div class="col-span-1">
                <label>Amount (Kobo)</label>
                <input type="number" name="amount_kobo" placeholder="00" class="w-full border p-2 rounded">
            </div>
            <div class="col-span-2">
                <label>Being Payment For</label>
                <input type="text" name="payment_for" placeholder="e.g. Tuition Fee" class="w-full border p-2 rounded" required>
            </div>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Generate Receipt</button>
        </form>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-xl font-bold mb-4">Recent Receipts</h2>
        <table class="w-full text-left">
            <thead>
                <tr class="border-b">
                    <th class="p-2">Date</th>
                    <th class="p-2">Payer</th>
                    <th class="p-2">Amount</th>
                    <th class="p-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($receipts as $r)
                <tr class="border-b">
                    <td class="p-2">{{ $r->receipt_date }}</td>
                    <td class="p-2">{{ $r->received_from }}</td>
                    <td class="p-2">₦{{ number_format($r->amount_naira) }}</td>
                    <td class="p-2 flex gap-4">
                    <a href="{{ route('receipts.show', $r->id) }}" class="text-blue-600 underline">View/Print</a>

                    <form action="{{ route('receipts.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this receipt?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 underline">Delete</button>
                    </form>
                </td>
                </tr>
                
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection