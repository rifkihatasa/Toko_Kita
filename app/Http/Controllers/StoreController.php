<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Http\Requests\StoreStoreRequest;
use App\Http\Requests\StoreUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class StoreController extends Controller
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
        $this->authorize('viewAny', Store::class);

        $user = $request->user();
        $query = Store::query();

        if ($user->role === 'penjual') {
            $query->where('user_id', $user->id);
        } elseif ($user->role === 'pembeli') {
            // Buyers can see all stores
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
    public function store(StoreStoreRequest $request): JsonResponse
    {
        $this->authorize('create', Store::class);

        $data = $request->validated();
        if (!isset($data['user_id']) && $request->user()->role === 'pembeli') {
            $data['user_id'] = $request->user()->id;
        }

        $resource = Store::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Store created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Store $store): JsonResponse
    {
        $this->authorize('view', $store);

        return response()->json([
            'status' => 'success',
            'data' => $store
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreUpdateRequest $request, Store $store): JsonResponse
    {
        $this->authorize('update', $store);

        $data = $request->validated();
        $store->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Store updated successfully',
            'data' => $store
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Store $store): JsonResponse
    {
        $this->authorize('delete', $store);

        $store->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Store deleted successfully'
        ]);
    }
}
