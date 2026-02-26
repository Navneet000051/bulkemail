<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\CompanyDataTable;
use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;


class CompanyController extends Controller implements HasMiddleware
{
    public function __construct() {}
    public static function middleware(): array
    {

        return [
            new Middleware('permission:view_company', only: ['index']),
            new Middleware('permission:add_company', only: ['create', 'store']),
            new Middleware('permission:edit_company', only: ['edit', 'update']),
            new Middleware('permission:delete_company', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(CompanyDataTable $datatable)
    {
        $data['title'] = 'Company';
        return $datatable->render('admin.company.index', $data);
    }

    public function create()
    {
        $data['title'] = 'Create Company';
        return view('admin.company.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $total = Company::count();
        $position_by = $total + 1;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('company', 'public');
        }

        $request->validate([
            'company_name' => 'required|string|',
            'address' => 'required|string|',
            'logo' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:2048',

        ]);
        // Create a new company instance
        $company = new Company();
        $company->company_name = $request->company_name;
        $company->address = $request->address;
        $company->logo = $logoPath;
        $company->position_by = $position_by;
        $company->save();
        Session::flash('success', 'Data added successfully!');

        // Redirect back with success or error message
        return redirect()->route('admin.company.index');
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

        $data['title'] = 'Edit Company';
        $data['company'] = Company::find($id);
        return view('admin.company.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $total = Company::count();
        if ($request->hasFile('logo')) {

            $logoPath = $request->file('logo')->store('company', 'public');

            if (!empty($id)) {
                $company = Company::find($id);
                if ($company->logo) {
                    Storage::disk('public')->delete($company->logo);
                }
            }
        }
        if (!empty($id)) {
            $request->validate([
                'company_name' => 'required|string|',
                'address' => 'required|string|'
            ]);
            $company = Company::find($id);

            if (!empty($company)) {
                $company->update([
                    'company_name' => $request->company_name,
                    'address' => $request->address,
                    'logo' => isset($logoPath) ? $logoPath : $company->logo,
                ]);
                Session::flash('success', 'Data updated successfully!');
            } else {
                Session::flash('error', 'Company with ID ' . $id . ' not found.');
            }
        } else {
            Session::flash('error', 'Data not found!');
        }
        return redirect()->route('admin.company.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $company = Company::find($id);
        if (!empty($company)) {
            if (
                $company->departments()->exists() ||
                $company->designations()->exists() ||
                $company->staffdetails()->exists()
            ) {
                Session::flash('error', 'Cannot delete this company because it is associated with departments, designations, or staff.');
                return redirect()->route('admin.company.index');
            }
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }
            $company->delete();
            Session::flash('success', 'Data deleted successfully!');
        } else {
            Session::flash('error', 'Company with ID ' . $id . ' not found.');
        }
        return redirect()->route('admin.company.index');
    }
}
