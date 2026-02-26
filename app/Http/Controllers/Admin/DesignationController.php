<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\DesignationDataTable;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Department;
use App\Models\Designation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class DesignationController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view_designation', only: ['index']),
            new Middleware('permission:add_designation', only: ['create', 'store']),
            new Middleware('permission:edit_designation', only: ['edit', 'update']),
            new Middleware('permission:delete_designation', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(DesignationDataTable $datatable)
    {
        $data['title'] = 'Designation';
        return $datatable->render('admin.designation.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $data['title'] = 'Create Designation';
       $data['companies'] = Company::where('status', 1)->get();     
       $data['departments'] = Department::where('status', 1)->get();  
       return view('admin.designation.create', $data);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $total = Designation::count();
        $position_by = $total + 1;
            $request->validate([
                'company_id' => 'required|numeric|exists:companies,id',
                'department_id' => 'required|numeric|exists:departments,id',
                'designation_name' => [
                    'required',
                    'string',
                    Rule::unique('designations')->where(function ($query) use ($request) {
                        return $query->where('company_id', $request->company_id)
                                     ->where('department_id', $request->department_id);
                    })
                ],
            ]);
    
            // Create a new designation instance
            $designation = new Designation();
            $designation->company_id = $request->company_id;
            $designation->department_id = $request->department_id;
            $designation->designation_name = $request->designation_name;
            $designation->position_by = $position_by;
            $designation->save();
            Session::flash('success', 'Data added successfully!');
    
        // Redirect back with success or error message
        return redirect()->route('admin.designation.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['title'] = 'Edit Designation';
        $data['editdesignation'] = Designation::find($id);
        $data['companies'] = Company::where('status', 1)->get();
        $data['departments'] = Department::where(['status' => 1, 'company_id' => $data['editdesignation']->company_id])->get();
        return view('admin.designation.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (!empty($id)) {
            // Validate the incoming request data including the custom rule for duplicate entry
            $request->validate([
                'company_id' => 'required|numeric|exists:companies,id',
                'department_id' => 'required|numeric|exists:departments,id',
                'designation_name' => [
                    'required',
                    'string',
                    Rule::unique('designations')->where(function ($query) use ($request) {
                        return $query->where('company_id', $request->company_id)
                                     ->where('department_id', $request->department_id);
                    })->ignore($request->id)
                ],
            ]);
    
            $designation = Designation::find($id);
            if (!empty($designation)) {
                $designation->update([
                    'designation_name' => $request->designation_name,
                    'company_id' => $request->company_id,
                    'department_id' => $request->department_id,
                ]);
                Session::flash('success', 'Data updated successfully!');
            } else {
                Session::flash('error', 'Designation with ID ' . $id . ' not found.');
            }
        } else {
            Session::flash('error', 'Data not found!');
        }
    
        // Redirect back with success or error message
        return redirect()->route('admin.designation.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $designation = Designation::find($id);
        if (!empty($designation)) {
            $designation->delete();
            Session::flash('success', 'Data deleted successfully!');
        } else {
            Session::flash('error', 'Designation with ID ' . $id . ' not found.');
        }
    
        // Redirect back with success or error message
        return redirect()->route('admin.designation.index');
    }
    public function getDesignations(Request $request)
    {
        $designations = Designation::where('department_id', $request->department_id)
                                  ->where('status', 1)
                                  ->pluck('designation_name', 'id');
        return response()->json($designations);
    }
}
