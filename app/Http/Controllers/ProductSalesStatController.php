<?php

namespace App\Http\Controllers;

use App\Models\ProductSalesStat;
use App\Http\Requests\ProductSalesStatStoreRequest;
use App\Http\Requests\ProductSalesStatUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductSalesStatController extends Controller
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
        $this->authorize('viewAny', ProductSalesStat::class);

        $user = $request->user();
        $query = ProductSalesStat::query();

        if ($user->role === 'penjual') {
            $query->whereHas('product', fn($q) => $q->where('store_id', $user->store?->id));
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
    public function store(ProductSalesStatStoreRequest $request): JsonResponse
    {
        $this->authorize('create', ProductSalesStat::class);

        $data = $request->validated();

        $resource = ProductSalesStat::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'ProductSalesStat created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, ProductSalesStat $productSalesStat): JsonResponse
    {
        $this->authorize('view', $productSalesStat);

        return response()->json([
            'status' => 'success',
            'data' => $productSalesStat
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductSalesStatUpdateRequest $request, ProductSalesStat $productSalesStat): JsonResponse
    {
        $this->authorize('update', $productSalesStat);

        $data = $request->validated();
        $productSalesStat->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'ProductSalesStat updated successfully',
            'data' => $productSalesStat
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, ProductSalesStat $productSalesStat): JsonResponse
    {
        $this->authorize('delete', $productSalesStat);

        $productSalesStat->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'ProductSalesStat deleted successfully'
        ]);
    }
}
