<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        $sales = Sale::with(['user', 'items.product'])
            ->whereDate('created_at', $date)
            ->latest()
            ->get();

        $totalSales = $sales->sum('total');

        $totalTransactions = $sales->count();

        $totalProductsSold = $sales->sum(function ($sale) {
            return $sale->items->sum('quantity');
        });

        return view('admin.reports.index', compact(
            'sales',
            'date',
            'totalSales',
            'totalTransactions',
            'totalProductsSold'
        ));
    }
}
