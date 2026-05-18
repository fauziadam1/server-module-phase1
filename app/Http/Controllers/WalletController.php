<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\Transactions;
use App\Models\Wallet;
use Exception;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function all(Request $request) {
        $wallets = Wallet::where('user_id', $request->user()->id)->get();

        foreach ($wallets as $wallet) {
            $wallet->currency_code = Currency::where('id', $wallet->currency_id)->value('code');
            $wallet->balance = Transactions::where('wallet_id', $wallet->id)->value('amount');
            unset($wallet->currency_id);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Get all wallet successful',
            'data' => [
                'wallets' => $wallets
            ]
        ], 200);
    }

    public function index(int $walletId) {
        $wallet = Wallet::find($walletId);

        $wallet->currency_code = Currency::where('id', $wallet->currency_id)->value('code');
        unset($wallet->currency_id);
        $wallet->balance = Transactions::where('wallet_id', $wallet->id)->value('amount');

        return response()->json([
            'status' => 'success',
            'message' => 'Get detail wallet successful',
            'data' => $wallet 
        ], 200);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string',
                'currency_code' => 'required|exists:currencies,code'
            ]);

            $currency = Currency::where('code', $request->currency_code)->first();

            $wallet = Wallet::create([
                'name' => $request->name,
                'currency_id' => $currency->id,
                'user_id' => $request->user()->id
            ]);

            $wallet->currency_code = $request->currency_code;
            unset($wallet->currency_id);

            return response()->json([
                'status' => 'success' / 'error',
                'message' => 'Wallet added successful',
                'data' => $wallet
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field',
                'errors' => method_exists($e, 'errors') ? $e->errors() : $e->getMessage()
            ], 422);
        }
    }

    public function update(Request $request, int $walletId)
    {
        $wallet = Wallet::find($walletId);

        if (!$wallet) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not found'
            ], 404);
        }

        $request->validate([
            'name' => 'required|sometimes|string'
        ]);

        if ($request->user()->id !== $wallet->user_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Forbidden access'
            ], 403);
        }

        $currency = Currency::where('id', $wallet->currency_id)->value('code');

        $data = $request->only('name');

        $wallet->update($data);
        $wallet->currency_code = $currency;

        return response()->json([
            'status' => 'success',
            'message' => 'Wallet updated successful',
            'data' => $wallet
        ]);
    }

    public function delete(Request $request, int $walletId)
    {
        $wallet = Wallet::find($walletId);

        if (!$wallet) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not found'
            ], 404);
        }

        $wallet->delete();

        if ($request->user()->id !== $wallet->user_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Forbidden access'
            ], 403);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Wallet deleted successful'
        ], 200);
    }
}
