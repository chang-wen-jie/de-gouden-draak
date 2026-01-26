<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CashDeskController extends Controller
{
    public function index(): Response
    {
        $menuGroups = Menu::with('category:id,name')
            ->orderBy('id')
            ->get()
            ->groupBy('category.name');

        $frequentComments = (new OrderItem())
            ->getFrequentComments(OrderItem::query())
            ->limit(8)
            ->pluck('comment');

        $assignedTableId = auth()->user()->table_id;

        return Inertia::render('app/CashDesk', [
            'menuGroups' => $menuGroups,
            'frequentComments' => $frequentComments,
            'tableId' => $assignedTableId,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|exists:menus,id',
            'order.*.amount' => 'required|integer|min:1',
            'order.*.comment' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request) {
            $tableId = auth()->user()->table_id;

            $order = Order::create([
                'table_id' => $tableId,
                'status' => OrderStatus::PAID,
                'total_price' => 0,
            ]);

            $totalPrice = 0;

            foreach ($request->order as $item) {
                $menuItem = Menu::find($item['id']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menuItem->id,
                    'amount' => $item['amount'],
                    'price' => $menuItem->price,
                    'comment' => $item['comment'] ?? null,
                ]);

                $totalPrice += ($menuItem->price * $item['amount']);
            }

            $order->update(['total_price' => $totalPrice]);
        });

        return redirect()->back()->with('success', 'Bestelling succesvol opgeslagen!');
    }
}
