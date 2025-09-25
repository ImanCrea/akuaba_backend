<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateVisitRequest;
use App\Http\Requests\DeleteVisitRequest;
use App\Http\Requests\UpdateVisitRequest;
use App\Models\Visit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use stdClass;

class VisitController extends Controller
{
    /**
     * Display a listing of the visits.
     * @return JsonResponse
     */
    public function getVisits(): JsonResponse {
        $visits = Visit::all()->sortByDesc('id');
        $visitsData = $this->formatVisitItem($visits);
        return response()->json([
            'status' => 'success',
            'data' => $visitsData,
        ]);
    }

    public function getAVisit(int $id) {
        $visit = Visit::find($id);
        if(!$visit) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Visit not found'
            ], 404);
        }
        $visitData  = $this->formatVisitItem(collect([$visit]))[0];
        return response()->json([
            'status' => 'success',
            'data' => $visitData,
        ]);
    }

    public function storeVisit(CreateVisitRequest $request): JsonResponse {
        $validatedData = $request->validated();
        if ($request->hasFile('identity_photo')) {
            if ($request->file('identity_photo')->isValid()) {
                $path = $request->file('identity_photo')->store('media/visits', 'public');
                $validatedData['identity_photo'] = $path;
            } else {
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Invalid photo upload'
                ], 400);
            }
        }

        $visit = Visit::create([
            ...$validatedData,
            'status' => true,
            'user_id' => auth()->id(),
        ]);

        if($visit) {
            if($request->employeeIds && is_array($request->employeeIds)){
                $visit->employees()->attach($request->employeeIds);
            }
        }

        if (!$visit){
            return response()->json([
                'status' => 'failed',
                'message' => 'Visit creation failed'
            ], 500);
        }

        $visitData  = $this->formatVisitItem(collect([$visit]))[0];

        return response()->json([
            'status' => 'success',
            'message' => 'Visit created successfully',
            'data' => $visitData //$visit
        ], 201);
    }

    public function updateVisit(UpdateVisitRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $visit = Visit::find($request->route('id'));
        if (!$visit) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Visit not found'
            ], 404);
        }
        if ($request->hasFile('identity_photo')) {
            if($visit->identity_photo) {
                Storage::disk('public')->delete($visit->identity_photo);
            }
            if ($request->file('identity_photo')->isValid()) {
                $path = $request->file('identity_photo')->store('media/visits', 'public');
                $validatedData['identity_photo'] = $path;
            } else {
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Invalid photo upload'
                ], 400);
            }
        }

        $visit->update($validatedData);
        $visitUpdated = $visit;
        if($visitUpdated){
            if($request->employeeIds && is_array($request->employeeIds)){
                $visit->employees()->detach();
                $visitUpdated->employees()->attach($request->employeeIds);
            }
        }

        $visitData  = $this->formatVisitItem(collect([$visitUpdated]))[0];
        return response()->json([
            'status' => 'success',
            'message' => 'Visit updated successfully',
            'data' => $visitData
        ]);
    }
    protected function formatVisitItem($visits): array {
        $visitsData = [];
        foreach ($visits as $visit) {
            $department = $visit->department()->first()?->title;
            $username = $visit->user()->first()?->name;
            $visitType = $visit->visitType()->first()?->title;
            $obj = new stdClass();
            $obj->id = $visit->id;
            $obj->first_name = $visit->first_name;
            $obj->last_name = $visit->last_name;
            $obj->visit_reason = $visit->visit_reason;
            $obj->phone_number = $visit->phone_number;
            $obj->identity_number = $visit->identity_number;
            $obj->identity_photo = $visit->identity_photo ? asset('storage/' . $visit->identity_photo) : null;
            $obj->identity_photo_original = $visit->identity_photo ?: null;
            $obj->start_date = $visit->start_date;
            $obj->end_date = $visit->end_date;
            $obj->status = $visit->status;
            $obj->visit_type_id = $visit->visit_type_id;
            $obj->visit_type_title = $visitType;
            $obj->department_id = $visit->department_id;
            $obj->department_name = $department;
            $obj->user_id = $visit->user_id;
            $obj->editor = $username;
            $obj->employees = $visit->employees()->get([
                'employees.id',
                'first_name',
                'last_name',
                'photo'
            ])->toArray();
            $obj->employee_ids = $visit->employees()->pluck('employees.id')->toArray();
            $visitsData[] = $obj;
        }

        return $visitsData;
    }

    public function deleteVisits(DeleteVisitRequest $request): JsonResponse {
        $visitsIds = $request->validated('visitsIds');
        $visitsPhotos = $request->validated('visitsPhotos');
        Visit::whereIn('id', $visitsIds)->delete();
        if ($visitsPhotos) {
            foreach ($visitsPhotos as $photo) {
                if ($photo) {
                    Storage::disk('public')->delete($photo);
                }
            }
        }
        return response()->json([
            'status' => 'success',
            'message' => 'Visit(s) deleted successfully',
        ]);
    }
}
