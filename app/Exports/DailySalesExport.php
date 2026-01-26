<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;


class DailySalesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $date;

    public function __construct($date)
    {
        $this->date = $date;
    }

    /**
    * @return Collection
    */
    public function collection(): Collection
    {
        return Order::with('items')
            ->whereDate('created_at', $this->date)
            ->where('status', 'paid')
            ->get();
    }

    public function headings(): array
    {
        return [
            ['DAGELIJKS VERKOOPRAPPORT'],
            ['Datum: ' . $this->date->format('d-m-Y')],
            [''],
            ['Order ID', 'Tijd', 'Totaalprijs', 'Gerechten']
        ];
    }

    public function map($order): array
    {
        return [
            $order->id,
            $order->created_at->format('H:i:s'),
            '€ ' . number_format($order->total_price, 2),
            $order->items->sum('amount'),
        ];
    }
}
