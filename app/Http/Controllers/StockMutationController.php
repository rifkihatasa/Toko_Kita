<?php

namespace App\Http\Controllers;

use App\Models\StockMutation;
use App\Http\Requests\StockMutationStoreRequest;
use App\Http\Requests\StockMutationUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class StockMutationController extends Controller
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
        $this->authorize('viewAny', StockMutation::class);

        $user = $request->user();
        $query = StockMutation::query();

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
    public function store(StockMutationStoreRequest $request): JsonResponse
    {
        $this->authorize('create', StockMutation::class);

        $data = $request->validated();

        $resource = StockMutation::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'StockMutation created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, StockMutation $stockMutation): JsonResponse
    {
        $this->authorize('view', $stockMutation);

        return response()->json([
            'status' => 'success',
            'data' => $stockMutation
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StockMutationUpdateRequest $request, StockMutation $stockMutation): JsonResponse
    {
        $this->authorize('update', $stockMutation);

        $data = $request->validated();
        $stockMutation->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'StockMutation updated successfully',
            'data' => $stockMutation
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, StockMutation $stockMutation): JsonResponse
    {
        $this->authorize('delete', $stockMutation);

        $stockMutation->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'StockMutation deleted successfully'
        ]);
    }
}
