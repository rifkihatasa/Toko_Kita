<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Http\Requests\CartStoreRequest;
use App\Http\Requests\CartUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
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
        $this->authorize('viewAny', Cart::class);

        $user = $request->user();
        $query = Cart::query();

        if ($user->role === 'penjual') {
            // Sellers can view all public reviews/wishlists or details
        } elseif ($user->role === 'pembeli') {
            $query->where('user_id', $user->id);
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
    public function store(CartStoreRequest $request): JsonResponse
    {
        $this->authorize('create', Cart::class);

        $data = $request->validated();
        if (!isset($data['user_id']) && $request->user()->role === 'pembeli') {
            $data['user_id'] = $request->user()->id;
        }

        $resource = Cart::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Cart created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Cart $cart): JsonResponse
    {
        $this->authorize('view', $cart);

        return response()->json([
            'status' => 'success',
            'data' => $cart
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CartUpdateRequest $request, Cart $cart): JsonResponse
    {
        $this->authorize('update', $cart);

        $data = $request->validated();
        $cart->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Cart updated successfully',
            'data' => $cart
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Cart $cart): JsonResponse
    {
        $this->authorize('delete', $cart);

        $cart->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Cart deleted successfully'
        ]);
    }
}
