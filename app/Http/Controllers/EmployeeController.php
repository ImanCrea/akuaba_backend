<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateEmployeeRequest;
use App\Http\Requests\DeleteEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Storage;
use stdClass;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the employees.
     * @return JsonResponse
     */
    public function getEmployees(): JsonResponse {
        $employees = Employee::all()->sortByDesc('id');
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
            $obj->photo_original = $employee->photo ? $employee->photo : null;

            $employeesData[] = $obj;
        }

        return response()->json([
            'status' => 'success',
            'data' => $employeesData,
        ]);
    }

    /**
     * Display the specified employee.
     * @param int $id
     * @return JsonResponse
     */
    public function getAnEmployee(int $id): JsonResponse {
        $employee = Employee::find($id);
        if(!$employee) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Employee not found'
            ], 404);
        }

        $obj = new stdClass();
        $position = $employee->position()->first()?->title;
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
        $employeeData = $obj;

        return response()->json([
            'status' => 'success',
            'data' => $employeeData,
        ]);
    }

    /**
     * Store a newly created employee in storage.
     * @param CreateEmployeeRequest $request
     * @return JsonResponse
     */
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

    /**
     * Update the specified employee in storage.
     * @param UpdateEmployeeRequest $request
     * @return JsonResponse
     */
    public function updateEmployee(UpdateEmployeeRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $employee = Employee::find($request->route('id'));
        if (!$employee) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Employee not found'
            ], 404);
        }

        if ($request->hasFile('photo')) {
            if($employee->photo) {
                Storage::disk('public')->delete($employee->photo);
            }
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

        $employee->update($validatedData);
        return response()->json([
            'status' => 'success',
            'message' => 'Employee updated successfully',
            'data' => $employee
        ]);
    }

    /**
     * Remove the specified employee from storage.
     * @param DeleteEmployeeRequest $request
     * @return JsonResponse
     */
    public function deleteEmployees(DeleteEmployeeRequest $request): JsonResponse
    {
        $employeeIds = $request->validated('employeeIds');
        $employeePhotos = $request->validated('employeePhotos');
        Employee::whereIn('id', $employeeIds)->delete();
        if ($employeePhotos) {
            foreach ($employeePhotos as $photo) {
                if ($photo) {
                    Storage::disk('public')->delete($photo);
                }
            }
        }
        return response()->json([
            'status' => 'success',
            'message' => 'Employee(s) deleted successfully',
        ]);
    }
}
