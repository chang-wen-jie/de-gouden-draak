<?php

namespace App\Http\Controllers;

use App\Models\DailySalesReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DailySalesReportController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('app/Reports', [
            'reports' => DailySalesReport::orderBy('created_at', 'desc')->get()
        ]);
    }

    public function download(DailySalesReport $report): StreamedResponse
    {
        return Storage::disk('public')->download($report->file_path);
    }
}
