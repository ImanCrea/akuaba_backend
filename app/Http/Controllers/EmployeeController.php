<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateEmployeeRequest;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\JsonResponse;
use stdClass;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the employees.
     * @return JsonResponse
     */
    public function getEmployees(): JsonResponse {
        $employees = Employee::all();
        $employeesData = [];
        foreach ($employees as $employee) {
            $position = $employee->position()->first()?->title;
            $obj = new stdClass();
            $obj->id = $employee->id;
            $obj->first_name = $employee->first_name;
            $obj->last_name = $employee->last_name;
            $obj->phone_number = $employee->phone_number;
            $obj->email = $employee->email;
            $obj->position_id = $employee->position_id;
            $obj->position_title = $position;
            $obj->gender = $employee->gender;
            $obj->birth_date = $employee->birth_date;
            $obj->hire_date = $employee->hire_date;
            $obj->user_id = $employee->user_id;
            $obj->photo = $employee->photo ? asset('storage/' . $employee->photo) : null;

            $employeesData[] = $obj;
        }

        return response()->json([
            'status' => 'success',
            'data' => $employeesData,
        ]);

    }

    public function storeEmployee(CreateEmployeeRequest $request): JsonResponse {
        $validatedData = $request->validated();
        if ($request->hasFile('photo')) {
            if ($request->file('photo')->isValid()) {
                $path = $request->file('photo')->store('media/employees', 'public');
                $validatedData['photo'] = $path;
            } else {
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Invalid photo upload'
                ], 400);
            }
        }
        $employee = Employee::create([
            ...$validatedData,
            'user_id' => auth()->id(),
        ]);

        if(!$employee) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Employee creation failed'
            ], 500);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Employee created successfully',
            'data' => $employee
        ], 201);
    }
}
