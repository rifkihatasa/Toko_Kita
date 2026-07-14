<?php

namespace App\Http\Controllers;

use App\Models\MonthlySalesSummary;
use App\Http\Requests\MonthlySalesSummaryStoreRequest;
use App\Http\Requests\MonthlySalesSummaryUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MonthlySalesSummaryController extends Controller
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
        $this->authorize('viewAny', MonthlySalesSummary::class);

        $user = $request->user();
        $query = MonthlySalesSummary::query();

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
    public function store(MonthlySalesSummaryStoreRequest $request): JsonResponse
    {
        $this->authorize('create', MonthlySalesSummary::class);

        $data = $request->validated();
        if (!isset($data['store_id']) && $request->user()->role === 'penjual') {
            $data['store_id'] = $request->user()->store?->id;
        }

        $resource = MonthlySalesSummary::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'MonthlySalesSummary created successfully',
            'data' => $resource
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, MonthlySalesSummary $monthlySalesSummary): JsonResponse
    {
        $this->authorize('view', $monthlySalesSummary);

        return response()->json([
            'status' => 'success',
            'data' => $monthlySalesSummary
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MonthlySalesSummaryUpdateRequest $request, MonthlySalesSummary $monthlySalesSummary): JsonResponse
    {
        $this->authorize('update', $monthlySalesSummary);

        $data = $request->validated();
        $monthlySalesSummary->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'MonthlySalesSummary updated successfully',
            'data' => $monthlySalesSummary
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, MonthlySalesSummary $monthlySalesSummary): JsonResponse
    {
        $this->authorize('delete', $monthlySalesSummary);

        $monthlySalesSummary->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'MonthlySalesSummary deleted successfully'
        ]);
    }
}
