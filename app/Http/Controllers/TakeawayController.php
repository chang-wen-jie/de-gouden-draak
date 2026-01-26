<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use chillerlan\QRCode\QRCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TakeawayController extends Controller
{
    public function index(): Response
    {
        $menuGroups = Menu::with('category:id,name')
            ->orderBy('id')
            ->get()
            ->groupBy('category.name');

        return Inertia::render('website/Takeaway', [
            'menuGroups' => $menuGroups
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'cart' => 'required|array|min:1',
            'cart.*.id' => 'required|exists:menus,id',
            'cart.*.amount' => 'required|integer|min:1',
        ]);

        $order = Order::create([
            'table_id' => null,
            'status' => OrderStatus::UNPAID,
            'total_price' => 0,
        ]);

        $totalPrice = 0;

        foreach ($request->cart as $item) {
            $menuItem = Menu::find($item['id']);

            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $menuItem->id,
                'amount' => $item['amount'],
                'price' => $menuItem->price,
            ]);

            $totalPrice += ($menuItem->price * $item['amount']);
        }

        $order->update(['total_price' => $totalPrice]);

        return redirect()->route('website.takeaway.success', ['order' => $order->id]);
    }

    public function success(Order $order): Response
    {
        $order->load('items.menu');

        $qrString = "Bestelling #{$order->id}\n";
        foreach ($order->items as $item) {
            $qrString .= "{$item->amount}x {$item->menu->naam} ({$item->menu->menunummer})\n";
        }

        $qrCode = (new QRCode())->render($qrString);

        return Inertia::render('website/TakeawaySuccess', [
            'order' => $order,
            'qrCode' => $qrCode,
        ]);
    }
}
