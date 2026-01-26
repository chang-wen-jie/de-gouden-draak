<?php

namespace App\Console\Commands;

use App\Exports\DailySalesExport;
use App\Models\DailySalesReport;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;

class GenerateDailySalesReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sales:generate-daily-report';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $yesterday = Carbon::today();
        $fileName = 'sales_report_' . $yesterday->format('Y-m-d') . '.xlsx';
        $filePath = 'reports/' . $fileName;

        $orders = Order::whereDate('created_at', $yesterday)->where('status', 'paid');

        if ($orders->count() === 0) {
            $this->info('No sales found for ' . $yesterday->toDateString());
            return;
        }

        Excel::store(new DailySalesExport($yesterday), $filePath, 'public');

        DailySalesReport::create([
            'file_path' => $filePath,
            'revenue' => $orders->sum('total_price'),
            'orders' => $orders->count(),
            'created_at' => $yesterday,
        ]);

        $this->info('Report generated successfully: ' . $fileName);
    }
}
