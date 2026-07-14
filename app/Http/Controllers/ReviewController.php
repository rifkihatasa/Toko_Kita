<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Http\Requests\ReviewStoreRequest;
use App\Http\Requests\ReviewUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ReviewController extends Controller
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
        $this->authorize('viewAny', Review::class);

        $user = $request->user();
        $query = Review::query();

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
    public function store(ReviewStoreRequest $request): JsonResponse
    {
        $this->authorize('create', Review::class);

        $data = $request->validated();
        if (!isset($data['user_id']) && $request->user()->role === 'pembeli') {
            $data['user_id'] = $request->user()->id;
        }

        $resource = Review::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Review created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Review $review): JsonResponse
    {
        $this->authorize('view', $review);

        return response()->json([
            'status' => 'success',
            'data' => $review
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ReviewUpdateRequest $request, Review $review): JsonResponse
    {
        $this->authorize('update', $review);

        $data = $request->validated();
        $review->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Review updated successfully',
            'data' => $review
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Review $review): JsonResponse
    {
        $this->authorize('delete', $review);

        $review->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Review deleted successfully'
        ]);
    }
}
