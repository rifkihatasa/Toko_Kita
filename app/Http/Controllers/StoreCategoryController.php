<?php

namespace App\Http\Controllers;

use App\Models\StoreCategory;
use App\Http\Requests\StoreCategoryStoreRequest;
use App\Http\Requests\StoreCategoryUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class StoreCategoryController extends Controller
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
        $this->authorize('viewAny', StoreCategory::class);

        $user = $request->user();
        $query = StoreCategory::query();

        if ($user->role === 'penjual') {
            $query->where('store_id', $user->store?->id);
        } elseif ($user->role === 'pembeli') {
            // Buyers can view products/vouchers/categories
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
    public function store(StoreCategoryStoreRequest $request): JsonResponse
    {
        $this->authorize('create', StoreCategory::class);

        $data = $request->validated();
        if (!isset($data['store_id']) && $request->user()->role === 'penjual') {
            $data['store_id'] = $request->user()->store?->id;
        }

        $resource = StoreCategory::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'StoreCategory created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, StoreCategory $storeCategory): JsonResponse
    {
        $this->authorize('view', $storeCategory);

        return response()->json([
            'status' => 'success',
            'data' => $storeCategory
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCategoryUpdateRequest $request, StoreCategory $storeCategory): JsonResponse
    {
        $this->authorize('update', $storeCategory);

        $data = $request->validated();
        $storeCategory->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'StoreCategory updated successfully',
            'data' => $storeCategory
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, StoreCategory $storeCategory): JsonResponse
    {
        $this->authorize('delete', $storeCategory);

        $storeCategory->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'StoreCategory deleted successfully'
        ]);
    }
}
