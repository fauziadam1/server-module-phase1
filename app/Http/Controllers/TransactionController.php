<?php

namespace App\Http\Controllers;

use App\Models\Transactions;
use App\Models\Wallet;
use Exception;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        try {
            $request->validate([
                'wallet_id' => 'required|exists:wallets,id',
                'category_id' => 'required|exists:categories,id',
                'amount' => 'required|integer|min:1',
                'date' => 'required|date_format:Y-m-d',
                'note' => 'nullable|string'
            ]);

            $transaction = Transactions::create([
                'wallet_id' => $request->wallet_id,
                'category_id' => $request->category_id,
                'amount' => $request->amount,
                'date' => $request->date,
                'note' => $request->note,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Transaction added successful',
                'data' => $transaction
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field',
                'errors' => method_exists($e, 'errors') ? $e->errors() : $e->getMessage()
            ]);
        }
    }

    public function delete(Request $request, int $id)
    {
        $transaction = Transactions::find($id);

        if (!$transaction) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not found'
            ], 404);
        }

        $user_id = $transaction->wallet->user_id;


        if ($request->user()->id !== $user_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Forbidden access'
            ], 403);
        }

        $transaction->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Transaction deleted successful'
        ], 200);
    }
}
