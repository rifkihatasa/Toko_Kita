<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use App\Http\Requests\ProductVariantStoreRequest;
use App\Http\Requests\ProductVariantUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductVariantController extends Controller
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
        $this->authorize('viewAny', ProductVariant::class);

        $user = $request->user();
        $query = ProductVariant::query();

        if ($user->role === 'penjual') {
            $query->whereHas('product', fn($q) => $q->where('store_id', $user->store?->id));
        } elseif ($user->role === 'pembeli') {
            // Buyers can view product variants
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
    public function store(ProductVariantStoreRequest $request): JsonResponse
    {
        $this->authorize('create', ProductVariant::class);

        $data = $request->validated();

        $resource = ProductVariant::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'ProductVariant created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, ProductVariant $productVariant): JsonResponse
    {
        $this->authorize('view', $productVariant);

        return response()->json([
            'status' => 'success',
            'data' => $productVariant
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductVariantUpdateRequest $request, ProductVariant $productVariant): JsonResponse
    {
        $this->authorize('update', $productVariant);

        $data = $request->validated();
        $productVariant->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'ProductVariant updated successfully',
            'data' => $productVariant
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, ProductVariant $productVariant): JsonResponse
    {
        $this->authorize('delete', $productVariant);

        $productVariant->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'ProductVariant deleted successfully'
        ]);
    }
}
