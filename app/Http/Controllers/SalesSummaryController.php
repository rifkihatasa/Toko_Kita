<?php

namespace App\Http\Controllers;

use App\Models\SalesSummary;
use App\Http\Requests\SalesSummaryStoreRequest;
use App\Http\Requests\SalesSummaryUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SalesSummaryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', SalesSummary::class);

        $user = $request->user();
        $query = SalesSummary::query();

        if ($user->role === 'penjual') {
            $query->where('store_id', $user->store?->id);
        } elseif ($user->role === 'pembeli') {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $perPage = $request->input('per_page', 15);
        $results = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $results
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SalesSummaryStoreRequest $request): JsonResponse
    {
        $this->authorize('create', SalesSummary::class);

        $data = $request->validated();
        if (!isset($data['store_id']) && $request->user()->role === 'penjual') {
            $data['store_id'] = $request->user()->store?->id;
        }

        $resource = SalesSummary::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'SalesSummary created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, SalesSummary $salesSummary): JsonResponse
    {
        $this->authorize('view', $salesSummary);

        return response()->json([
            'status' => 'success',
            'data' => $salesSummary
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SalesSummaryUpdateRequest $request, SalesSummary $salesSummary): JsonResponse
    {
        $this->authorize('update', $salesSummary);

        $data = $request->validated();
        $salesSummary->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'SalesSummary updated successfully',
            'data' => $salesSummary
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, SalesSummary $salesSummary): JsonResponse
    {
        $this->authorize('delete', $salesSummary);

        $salesSummary->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'SalesSummary deleted successfully'
        ]);
    }
}
