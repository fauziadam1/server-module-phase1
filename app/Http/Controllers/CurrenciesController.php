<?php

namespace App\Http\Controllers;

use App\Models\Currency;

class CurrenciesController extends Controller
{
    public function all()
    {
        $currencies = Currency::all();

        return response()->json([
            'message' => 'Get all currencies successful',
            'data' => $currencies
        ], 200);
    }
}
