<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Http\Requests\OrderItemStoreRequest;
use App\Http\Requests\OrderItemUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OrderItemController extends Controller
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
        $this->authorize('viewAny', OrderItem::class);

        $user = $request->user();
        $query = OrderItem::query();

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
    public function store(OrderItemStoreRequest $request): JsonResponse
    {
        $this->authorize('create', OrderItem::class);

        $data = $request->validated();

        $resource = OrderItem::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'OrderItem created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, OrderItem $orderItem): JsonResponse
    {
        $this->authorize('view', $orderItem);

        return response()->json([
            'status' => 'success',
            'data' => $orderItem
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(OrderItemUpdateRequest $request, OrderItem $orderItem): JsonResponse
    {
        $this->authorize('update', $orderItem);

        $data = $request->validated();
        $orderItem->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'OrderItem updated successfully',
            'data' => $orderItem
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, OrderItem $orderItem): JsonResponse
    {
        $this->authorize('delete', $orderItem);

        $orderItem->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'OrderItem deleted successfully'
        ]);
    }
}
