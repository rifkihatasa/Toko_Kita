<?php

namespace App\Http\Controllers;

use App\Models\SellerPerformanceStat;
use App\Http\Requests\SellerPerformanceStatStoreRequest;
use App\Http\Requests\SellerPerformanceStatUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SellerPerformanceStatController extends Controller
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
        $this->authorize('viewAny', SellerPerformanceStat::class);

        $user = $request->user();
        $query = SellerPerformanceStat::query();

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
    public function store(SellerPerformanceStatStoreRequest $request): JsonResponse
    {
        $this->authorize('create', SellerPerformanceStat::class);

        $data = $request->validated();
        if (!isset($data['store_id']) && $request->user()->role === 'penjual') {
            $data['store_id'] = $request->user()->store?->id;
        }

        $resource = SellerPerformanceStat::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'SellerPerformanceStat created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, SellerPerformanceStat $sellerPerformanceStat): JsonResponse
    {
        $this->authorize('view', $sellerPerformanceStat);

        return response()->json([
            'status' => 'success',
            'data' => $sellerPerformanceStat
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SellerPerformanceStatUpdateRequest $request, SellerPerformanceStat $sellerPerformanceStat): JsonResponse
    {
        $this->authorize('update', $sellerPerformanceStat);

        $data = $request->validated();
        $sellerPerformanceStat->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'SellerPerformanceStat updated successfully',
            'data' => $sellerPerformanceStat
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, SellerPerformanceStat $sellerPerformanceStat): JsonResponse
    {
        $this->authorize('delete', $sellerPerformanceStat);

        $sellerPerformanceStat->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'SellerPerformanceStat deleted successfully'
        ]);
    }
}
