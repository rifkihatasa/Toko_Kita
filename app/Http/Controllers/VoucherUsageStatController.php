<?php

namespace App\Http\Controllers;

use App\Models\VoucherUsageStat;
use App\Http\Requests\VoucherUsageStatStoreRequest;
use App\Http\Requests\VoucherUsageStatUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class VoucherUsageStatController extends Controller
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
        $this->authorize('viewAny', VoucherUsageStat::class);

        $user = $request->user();
        $query = VoucherUsageStat::query();

        if ($user->role === 'penjual') {
            $query->whereHas('voucher', fn($q) => $q->where('store_id', $user->store?->id));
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
    public function store(VoucherUsageStatStoreRequest $request): JsonResponse
    {
        $this->authorize('create', VoucherUsageStat::class);

        $data = $request->validated();

        $resource = VoucherUsageStat::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'VoucherUsageStat created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, VoucherUsageStat $voucherUsageStat): JsonResponse
    {
        $this->authorize('view', $voucherUsageStat);

        return response()->json([
            'status' => 'success',
            'data' => $voucherUsageStat
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(VoucherUsageStatUpdateRequest $request, VoucherUsageStat $voucherUsageStat): JsonResponse
    {
        $this->authorize('update', $voucherUsageStat);

        $data = $request->validated();
        $voucherUsageStat->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'VoucherUsageStat updated successfully',
            'data' => $voucherUsageStat
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, VoucherUsageStat $voucherUsageStat): JsonResponse
    {
        $this->authorize('delete', $voucherUsageStat);

        $voucherUsageStat->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'VoucherUsageStat deleted successfully'
        ]);
    }
}
