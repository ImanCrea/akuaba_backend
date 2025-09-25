<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the departments.
     * @return JsonResponse
     */
    public function getDepartments(): JsonResponse
    {
        $departments = Department::all('id', 'title')->sortBy('title')->values();
        return response()->json([
            'status' => 'success',
            'data' => $departments,
        ]);
    }

    public function storeDepartment()
    {

    }
}
