<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    // 🧩 Admin only
    public function index()
    {
        // Menampilkan semua transaksi beserta relasi
        $transactions = Transaction::with(['customer', 'book'])->get();
        return response()->json($transactions);
    }

    // 🧩 Customer only
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'total_amount' => 'required|numeric|min:0',
        ]);

        $transaction = Transaction::create([
            'order_number' => Str::uuid(),
            'customer_id' => Auth::id(),
            'book_id' => $validated['book_id'],
            'total_amount' => $validated['total_amount']
        ]);

        return response()->json([
            'message' => 'Transaction created successfully',
            'data' => $transaction
        ], 201);
    }

    // 🧩 Customer only (lihat transaksi miliknya)
    public function show($id)
    {
        $transaction = Transaction::with(['customer', 'book'])
            ->where('id', $id)
            ->where('customer_id', Auth::id())
            ->firstOrFail();

        return response()->json($transaction);
    }

    // 🧩 Customer only (update transaksi miliknya)
    public function update(Request $request, $id)
    {
        $transaction = Transaction::where('id', $id)
            ->where('customer_id', Auth::id())
            ->firstOrFail();

        $validated = $request->validate([
            'total_amount' => 'required|numeric|min:0',
        ]);

        $transaction->update($validated);

        return response()->json([
            'message' => 'Transaction updated successfully',
            'data' => $transaction
        ]);
    }

    // 🧩 Admin only
    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();

        return response()->json(['message' => 'Transaction deleted successfully']);
    }
}
