<?php

namespace App\Http\Controllers;

use App\Models\OrderReturn;
use App\Http\Requests\OrderReturnStoreRequest;
use App\Http\Requests\OrderReturnUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OrderReturnController extends Controller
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
        $this->authorize('viewAny', OrderReturn::class);

        $user = $request->user();
        $query = OrderReturn::query();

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
    public function store(OrderReturnStoreRequest $request): JsonResponse
    {
        $this->authorize('create', OrderReturn::class);

        $data = $request->validated();

        $resource = OrderReturn::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'OrderReturn created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, OrderReturn $orderReturn): JsonResponse
    {
        $this->authorize('view', $orderReturn);

        return response()->json([
            'status' => 'success',
            'data' => $orderReturn
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(OrderReturnUpdateRequest $request, OrderReturn $orderReturn): JsonResponse
    {
        $this->authorize('update', $orderReturn);

        $data = $request->validated();
        $orderReturn->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'OrderReturn updated successfully',
            'data' => $orderReturn
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, OrderReturn $orderReturn): JsonResponse
    {
        $this->authorize('delete', $orderReturn);

        $orderReturn->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'OrderReturn deleted successfully'
        ]);
    }
}
