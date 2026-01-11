<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $sales = OrderItem::with(['menu', 'order'])
        ->whereHas('order', function ($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        })
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'order_id' => $item->order_id,
                    'amount' => $item->amount,
                    'sale_date' => $item->order->created_at,
                    'menu' => $item->menu,
                ];
            });

        $totalRevenue = $sales->sum(fn($item) => $item['amount'] * $item['menu']['price']);
        $exVat = $totalRevenue / 1.06;

        return Inertia::render('app/SalesOverview', [
            'sales' => $sales,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'totals' => [
                'revenue' => $totalRevenue,
                'vat' => $totalRevenue - $exVat,
                'ex_vat' => $exVat
            ]
        ]);
    }
}
