<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateVisitTypeRequest;
use App\Models\VisitType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VisitTypeController extends Controller
{
    /**
     * Display a listing of the visit types.
     * @return JsonResponse
     */
    public function getVisitsTypes(): JsonResponse {
        $visitTypes = VisitType::all('id', 'title')->sortBy('title')->values();
        return response()->json([
            'status' => 'success',
            'data' => $visitTypes,
        ]);
    }

    public function storeVisitType(CreateVisitTypeRequest $request): JsonResponse {
        $validateData = $request->validated();

        $visitType = VisitType::create([
            ...$validateData
        ]);

        if (!$visitType){
            return response()->json([
                'status' => 'failed',
                'message' => 'Visit type creation failed'
            ], 500);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Visit type created successfully',
            'data' => $visitType
        ], 201);
    }
}
