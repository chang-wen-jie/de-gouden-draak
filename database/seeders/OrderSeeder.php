<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(database_path('data/sales.json'));
        $salesData = json_decode($json, true);
        $menus = Menu::all()->keyBy('id');
        $groupedSales = collect($salesData)->groupBy('sale_date');

        foreach ($groupedSales as $date => $items) {

            $order = Order::create([
                'table_id' => null,
                'status' => OrderStatus::PAID,
                'total_price' => 0,
                'created_at' => $date,
                'updated_at' => $date,
            ]);

            $orderTotal = 0;

            foreach ($items as $item) {
                $menuId = $item['menu_id'];

                if (!isset($menus[$menuId])) continue;

                $menuItem = $menus[$menuId];
                $price = $menuItem->price;
                $amount = $item['amount'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menuId,
                    'amount' => $amount,
                    'price' => $price,
                ]);

                $orderTotal += ($price * $amount);
            }

            $order->update(['total_price' => $orderTotal]);
        }
    }
}
