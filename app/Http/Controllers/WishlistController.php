<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Http\Requests\WishlistStoreRequest;
use App\Http\Requests\WishlistUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class WishlistController extends Controller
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
        $this->authorize('viewAny', Wishlist::class);

        $user = $request->user();
        $query = Wishlist::query();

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
    public function store(WishlistStoreRequest $request): JsonResponse
    {
        $this->authorize('create', Wishlist::class);

        $data = $request->validated();
        if (!isset($data['user_id']) && $request->user()->role === 'pembeli') {
            $data['user_id'] = $request->user()->id;
        }

        $resource = Wishlist::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Wishlist created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Wishlist $wishlist): JsonResponse
    {
        $this->authorize('view', $wishlist);

        return response()->json([
            'status' => 'success',
            'data' => $wishlist
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(WishlistUpdateRequest $request, Wishlist $wishlist): JsonResponse
    {
        $this->authorize('update', $wishlist);

        $data = $request->validated();
        $wishlist->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Wishlist updated successfully',
            'data' => $wishlist
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Wishlist $wishlist): JsonResponse
    {
        $this->authorize('delete', $wishlist);

        $wishlist->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Wishlist deleted successfully'
        ]);
    }
}
