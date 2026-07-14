<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use App\Http\Requests\CourierStoreRequest;
use App\Http\Requests\CourierUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CourierController extends Controller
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
        $this->authorize('viewAny', Courier::class);

        $user = $request->user();
        $query = Courier::query();

        if ($user->role === 'penjual') {
            
        } elseif ($user->role === 'pembeli') {
            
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
    public function store(CourierStoreRequest $request): JsonResponse
    {
        $this->authorize('create', Courier::class);

        $data = $request->validated();

        $resource = Courier::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Courier created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Courier $courier): JsonResponse
    {
        $this->authorize('view', $courier);

        return response()->json([
            'status' => 'success',
            'data' => $courier
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CourierUpdateRequest $request, Courier $courier): JsonResponse
    {
        $this->authorize('update', $courier);

        $data = $request->validated();
        $courier->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Courier updated successfully',
            'data' => $courier
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Courier $courier): JsonResponse
    {
        $this->authorize('delete', $courier);

        $courier->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Courier deleted successfully'
        ]);
    }
}
