<?php

namespace App\Http\Controllers;

use App\Models\OrderTracking;
use App\Http\Requests\OrderTrackingStoreRequest;
use App\Http\Requests\OrderTrackingUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OrderTrackingController extends Controller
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
        $this->authorize('viewAny', OrderTracking::class);

        $user = $request->user();
        $query = OrderTracking::query();

        if ($user->role === 'penjual') {
            $query->whereHas('order', fn($q) => $q->where('store_id', $user->store?->id));
        } elseif ($user->role === 'pembeli') {
            $query->whereHas('order', fn($q) => $q->where('buyer_id', $user->id));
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
    public function store(OrderTrackingStoreRequest $request): JsonResponse
    {
        $this->authorize('create', OrderTracking::class);

        $data = $request->validated();

        $resource = OrderTracking::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'OrderTracking created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, OrderTracking $orderTracking): JsonResponse
    {
        $this->authorize('view', $orderTracking);

        return response()->json([
            'status' => 'success',
            'data' => $orderTracking
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(OrderTrackingUpdateRequest $request, OrderTracking $orderTracking): JsonResponse
    {
        $this->authorize('update', $orderTracking);

        $data = $request->validated();
        $orderTracking->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'OrderTracking updated successfully',
            'data' => $orderTracking
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, OrderTracking $orderTracking): JsonResponse
    {
        $this->authorize('delete', $orderTracking);

        $orderTracking->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'OrderTracking deleted successfully'
        ]);
    }
}
