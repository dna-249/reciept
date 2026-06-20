<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Receipt;

class ReceiptController extends Controller
{
    // Show the form and list of recent receipts
    public function index()
    {
        $receipts = Receipt::latest()->get();
        return view('receipts.index', compact('receipts'));
    }

    // Save a new receipt
    public function store(Request $request)
    {
        if (!$request->filled('amount_kobo')) {
        $request->merge(['amount_kobo' => 0]);
    }
        $request->validate([
            'receipt_date'  => 'required|date',
            'received_from' => 'required|string|max:255',
            'amount_naira'  => 'required|numeric|min:0',
            'amount_kobo'   => 'required|integer|between:0,99',
            'payment_for'   => 'required|string',
        ]);

        Receipt::create($request->all());

        return redirect()->back()->with('success', 'Receipt recorded!');
    }

    // Individual view for printing
    public function show(Receipt $receipt)
    {
        return view('receipts.show', compact('receipt'));
    }

    public function destroy(Receipt $receipt)
{
    $receipt->delete();

    return redirect()->back()->with('success', 'Receipt deleted successfully!');
}
}