<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Http\Requests\VoucherStoreRequest;
use App\Http\Requests\VoucherUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class VoucherController extends Controller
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
        $this->authorize('viewAny', Voucher::class);

        $user = $request->user();
        $query = Voucher::query();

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
    public function store(VoucherStoreRequest $request): JsonResponse
    {
        $this->authorize('create', Voucher::class);

        $data = $request->validated();
        if (!isset($data['store_id']) && $request->user()->role === 'penjual') {
            $data['store_id'] = $request->user()->store?->id;
        }

        $resource = Voucher::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Voucher created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Voucher $voucher): JsonResponse
    {
        $this->authorize('view', $voucher);

        return response()->json([
            'status' => 'success',
            'data' => $voucher
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(VoucherUpdateRequest $request, Voucher $voucher): JsonResponse
    {
        $this->authorize('update', $voucher);

        $data = $request->validated();
        $voucher->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Voucher updated successfully',
            'data' => $voucher
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Voucher $voucher): JsonResponse
    {
        $this->authorize('delete', $voucher);

        $voucher->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Voucher deleted successfully'
        ]);
    }
}
