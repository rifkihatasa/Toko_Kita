<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Http\Requests\PaymentStoreRequest;
use App\Http\Requests\PaymentUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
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
        $this->authorize('viewAny', Payment::class);

        $user = $request->user();
        $query = Payment::query();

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
    public function store(PaymentStoreRequest $request): JsonResponse
    {
        $this->authorize('create', Payment::class);

        $data = $request->validated();

        $resource = Payment::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Payment created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Payment $payment): JsonResponse
    {
        $this->authorize('view', $payment);

        return response()->json([
            'status' => 'success',
            'data' => $payment
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PaymentUpdateRequest $request, Payment $payment): JsonResponse
    {
        $this->authorize('update', $payment);

        $data = $request->validated();
        $payment->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Payment updated successfully',
            'data' => $payment
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Payment $payment): JsonResponse
    {
        $this->authorize('delete', $payment);

        $payment->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Payment deleted successfully'
        ]);
    }
}
