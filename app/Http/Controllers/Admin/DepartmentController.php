<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\DepartmentDataTable;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class DepartmentController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view_departments', only: ['index']),
            new Middleware('permission:add_departments', only: ['create', 'store']),
            new Middleware('permission:edit_departments', only: ['edit', 'update']),
            new Middleware('permission:delete_departments', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */

    public function index(DepartmentDataTable $datatable)
    {
        $data['title'] = 'Department';
        return $datatable->render('admin.department.index', $data);
    }
    public function create()
    {
        $data['title'] = 'Create Department';
        $data['companies'] = Company::where('status', 1)->get();
        return view('admin.department.create', $data);
    }
    public function store(Request $request)
    {
        $total = Department::count();
        $position_by = $total + 1;
        $request->validate([
            'company_id' => 'required|numeric|exists:companies,id',
            'department_name' => [
                'required',
                'string',
                Rule::unique('departments')->where(function ($query) use ($request) {
                    return $query->where('company_id', $request->company_id);
                })
            ],
        ]);

        // Create a new department instance
        $department = new Department();
        $department->company_id = $request->company_id;
        $department->department_name = $request->department_name;
        $department->position_by = $position_by;
        $department->save();
        Session::flash('success', 'Data added successfully!');

        // Redirect back with success or error message
        return redirect()->route('admin.department.index');
    }
    public function show(string $id)
    {
        //
    }
    public function edit(string $id)
    {
        $data['title'] = 'Edit Department';
        $data['editdepartment'] = Department::find($id);
        $data['companies'] = Company::where('status', 1)->get();
        return view('admin.department.edit', $data);
    }
    public function update(Request $request, string $id)
    {
        if (!empty($id)) {

            $request->validate([
                'company_id' => 'required|numeric|exists:companies,id',
                'department_name' => [
                    'required',
                    'string',
                    Rule::unique('departments')->where(function ($query) use ($request) {
                        return $query->where('company_id', $request->company_id);
                    })->ignore($id)
                ],
            ]);

            $department = Department::find($id);
            if (!empty($department)) {
                $department->update([
                    'department_name' => $request->department_name,
                    'company_id' => $request->company_id,
                ]);
                Session::flash('success', 'Data updated successfully!');
            } else {
                Session::flash('error', 'Department with ID ' . $id . ' not found.');
            }
        } else {
            Session::flash('error', 'Data not found.');
        }

        // Redirect back with success or error message
        return redirect()->route('admin.department.index');
    }
    public function destroy(string $id)
    {
        $department = Department::find($id);
        if (!empty($department)) {
            if (
                $department->designations()->exists() ||
                $department->staffdetails()->exists()
            ) {
                Session::flash('error', 'Cannot delete this department because it is associated with designations or staff.');
                return redirect()->route('admin.department.index');
            }
            $department->delete();
            Session::flash('success', 'Data deleted successfully!');
        } else {
            Session::flash('error', 'Department with ID ' . $id . ' not found.');
        }

        // Redirect back with success or error message
        return redirect()->route('admin.department.index');
    }
    public function getDepartments(Request $request)
    {
        $departments = Department::where('company_id', $request->company_id)
            ->where('status', 1)
            ->pluck('department_name', 'id');
        return response()->json($departments);
    }
}
