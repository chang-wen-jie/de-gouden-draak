<?php

namespace App\Http\Controllers;

use App\Enums\HelpRequestStatus;
use App\Models\HelpRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HelpRequestController extends Controller
{
    public function index(): JsonResponse
    {
        $requests = HelpRequest::with('table')
            ->where('status', HelpRequestStatus::PENDING)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($requests);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate(['table_id' => 'required|exists:tables,id']);

        HelpRequest::firstOrCreate([
            'table_id' => $request->table_id,
            'status' => HelpRequestStatus::PENDING
        ]);

        return response()->json(['message' => 'Help requested']);
    }

    public function cancel(Request $request): JsonResponse
    {
        $request->validate(['table_id' => 'required|exists:tables,id']);

        HelpRequest::where('table_id', $request->table_id)
            ->where('status', 'pending')
            ->delete();

        return response()->json(['message' => 'Help request cancelled']);
    }

    public function resolve(HelpRequest $helpRequest): JsonResponse
    {
        $helpRequest->update(['status' => HelpRequestStatus::RESOLVED]);
        return response()->json(['message' => 'Help request resolved']);
    }
}
