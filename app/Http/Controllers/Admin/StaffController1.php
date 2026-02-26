<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\StaffDataTable;
use App\Http\Controllers\Controller;
use App\Traits\FileUploadTrait;
use App\Http\Requests\SubmitStaffRequest;
use App\Http\Requests\UpdateStaffRequeat;
use App\Models\city;
use App\Models\Company;
use App\Models\country;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Smtpsetting;
use Spatie\Permission\Models\Role;
use App\Models\Staff;
use Illuminate\Support\Facades\DB;
use App\Models\StaffEducationDocument;
use App\Models\state;
use App\Models\TeamMember;
use App\Models\TemplateSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class StaffController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view_staffs', only: ['index']),
            new Middleware('permission:add_staffs', only: ['create', 'store']),
            new Middleware('permission:edit_staffs', only: ['edit', 'update']),
            new Middleware('permission:delete_staffs', only: ['destroy']),
        ];
    }
    use FileUploadTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(StaffDataTable $datatable)
    {
        $data['title'] = 'Staff';
        return $datatable->render('admin.staff.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $data['title'] = 'Create Staff';
        $data['countries'] = country::get();
        $data['companies'] = Company::where('status', 1)->get();
        $data['departments'] = Department::where('status', 1)->get();    
        $data['smtpsettings'] = Smtpsetting::where('status', 1)->get();
        $data['templatesettings'] = TemplateSetting::get();
        $data['roles'] = Role::where('status', 1)->get();

        return view('admin.staff.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store1(SubmitStaffRequest $request)
    {

        DB::beginTransaction();

        try {
            // Upload files
            $iconPath = $request->hasFile('icon') ? $this->uploadFile($request->file('icon'), 'admin') : null;
            $aadharPath = $request->hasFile('aadhar') ? $this->uploadFile($request->file('aadhar'), 'personaldocument') : null;
            $pancardPath = $request->hasFile('pancard') ? $this->uploadFile($request->file('pancard'), 'personaldocument') : null;
            $domicilePath = $request->hasFile('domicile') ? $this->uploadFile($request->file('domicile'), 'personaldocument') : null;
            $bankdoc1Path = $request->hasFile('bankdoc1') ? $this->uploadFile($request->file('bankdoc1'), 'bankdocument') : null;
            $bankdoc2Path = $request->hasFile('bankdoc2') ? $this->uploadFile($request->file('bankdoc2'), 'bankdocument') : null;
            $experienceletterPath = $request->hasFile('experience_letter') ? $this->uploadFile($request->file('experience_letter'), 'companydocument') : null;
            $offerletterPath = $request->hasFile('offer_letter') ? $this->uploadFile($request->file('offer_letter'), 'companydocument') : null;
            $revealingletterPath = $request->hasFile('revealing_letter') ? $this->uploadFile($request->file('revealing_letter'), 'companydocument') : null;
            $joiningletterPath = $request->hasFile('joining_letter') ? $this->uploadFile($request->file('joining_letter'), 'companydocument') : null;

            // Step 1: Create User
            $user = new User();
            $user->name = $request->first_name . ' ' . ($request->last_name ?? '');
            $user->email = $request->email;
            $user->password = bcrypt($request->password);
            $user->mobile = $request->mobile;
            $user->address = $request->address;
            $user->icon = $iconPath ?? '';

            $user->assignRole($request->role_id); // Directly assign the role by role ID
            $user->save();

            $staff = new Staff();
            $staff->user_id = $user->id;
            $employee_id = 'emp_' . now()->format('Ymd') . $user->id;
            $staff->employee_id = $employee_id;
            $staff->first_name = $request->first_name;
            $staff->last_name = $request->last_name ?? '';
            $staff->email = $request->email;
            $staff->password = bcrypt($request->password);
            $staff->mobile = $request->mobile;
            $staff->alternate_mobile = $request->alternate_mobile ?? '';
            $staff->gender = $request->gender;
            $staff->dob = $request->dob ?? '';
            $staff->marital_status = $request->marital_status;
            $staff->p_country = $request->pcountry_id;
            $staff->p_state = $request->pstate_id;
            $staff->p_city = $request->pcity_id;
            $staff->p_pincode = $request->permanent_pincode;
            $staff->p_address = $request->permanentaddress;
            $staff->r_country = $request->country_id;
            $staff->r_state = $request->state_id;
            $staff->r_city = $request->city_id;
            $staff->r_pincode = $request->pincode;
            $staff->r_address = $request->address;
            $staff->company_id = $request->company_id;
            $staff->department_id = $request->department_id;
            $staff->designation_id = $request->designation_id;
            $staff->role_id = $request->role_id;
            $staff->joining_date = $request->joindate;
            $staff->confirmation_date = $request->confirmationdate;
            $staff->exit_date = $request->exitdate ?? '';
            $staff->icon = $iconPath ?? '';
            $staff->aadhar_number = $request->aadharnumber ?? '';
            $staff->aadhar_certificate = $aadharPath ?? '';
            $staff->pan_number = $request->pannumber ?? '';
            $staff->pan_certificate = $pancardPath ?? '';
            $staff->domicile = $domicilePath ?? '';
            $staff->employee_category = $request->employee_category;
            $staff->experience_letter = $experienceletterPath ?? '';
            $staff->offer_letter = $offerletterPath ?? '';
            $staff->revealing_letter = $revealingletterPath ?? '';
            $staff->joining_letter = $joiningletterPath ?? '';
            $staff->bankname = $request->bankname;
            $staff->accountnumber = $request->accountnumber;
            $staff->ifsccode = $request->ifsccode;
            $staff->bankaddress = $request->bankaddress;
            $staff->bankdoc1 = $bankdoc1Path ?? '';
            $staff->bankdoc2 = $bankdoc2Path ?? '';
            $staff->save();

            // Step 3: Create StaffEducationDocuments if any
            if ($request->hasFile('certificate')) {
                $documentTypes = $request->document_type;
                $documentNames = $request->document_name;
                foreach ($request->file('certificate') as $key => $file) {
                    $path = $this->uploadFile($file, 'educationdocument');

                    $doc = new StaffEducationDocument();
                    $doc->user_id = $user->id;
                    $doc->document_type = $documentTypes[$key];
                    $doc->document_name = $documentNames[$key] ?? '';
                    $doc->certificate = $path;
                    $doc->save();
                }
            }

            DB::commit();
            Session::flash('success', 'Staff added successfully!');
            return redirect()->route('admin.staff.index');
        } catch (\Exception $e) {
            DB::rollBack();


            if (!empty($iconPath) && Storage::disk('public')->exists($iconPath)) {
                Storage::disk('public')->delete($iconPath);
            }

            if (!empty($aadharPath) && Storage::disk('public')->exists($aadharPath)) {
                Storage::disk('public')->delete($aadharPath);
            }

            if (!empty($pancardPath) && Storage::disk('public')->exists($pancardPath)) {
                Storage::disk('public')->delete($pancardPath);
            }

            if (!empty($domicilePath) && Storage::disk('public')->exists($domicilePath)) {
                Storage::disk('public')->delete($domicilePath);
            }

            if (!empty($experienceletterPath) && Storage::disk('public')->exists($experienceletterPath)) {
                Storage::disk('public')->delete($experienceletterPath);
            }

            if (!empty($offerletterPath) && Storage::disk('public')->exists($offerletterPath)) {
                Storage::disk('public')->delete($offerletterPath);
            }

            if (!empty($revealingletterPath) && Storage::disk('public')->exists($revealingletterPath)) {
                Storage::disk('public')->delete($revealingletterPath);
            }

            if (!empty($joiningletterPath) && Storage::disk('public')->exists($joiningletterPath)) {
                Storage::disk('public')->delete($joiningletterPath);
            }
            Session::flash('error', 'Failed to add staff: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }
public function store(SubmitStaffRequest $request)
{
    DB::beginTransaction();

    try {
        // Step 1: Create User
        $user = new User();
        $user->name = trim($request->first_name . ' ' . $request->last_name);
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->mobile = $request->mobile;
        $user->save();

        // Assign role (by role name or ID)
        $user->assignRole($request->role_id);

        // Step 2: Create Staff Record
        $staff = new Staff();
        $staff->user_id = $user->id;
        $staff->employee_id = 'emp_' . now()->format('Ymd') . $user->id;
        $staff->first_name = $request->first_name;
        $staff->last_name = $request->last_name;
        $staff->email = $request->email;
        $staff->password = bcrypt($request->password);
        $staff->mobile = $request->mobile;
        $staff->role_id = $request->role_id;
        $staff->company_id = $request->company_id;
        $staff->department_id = $request->department_id;
        $staff->designation_id = $request->designation_id;
        $staff->signature_id = $request->signature_id;
        $staff->smtp_id = $request->smtp_id;
        $staff->template_id = $request->template_id;
        $staff->save();

        DB::commit();

        Session::flash('success', 'Staff added successfully!');
        return redirect()->route('admin.staff.index');

    } catch (\Exception $e) {
        DB::rollBack();
        Session::flash('error', 'Failed to add staff: ' . $e->getMessage());
        return redirect()->back()->withInput();
    }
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
    public function edit1(string $id)
    {
        $data['title'] = 'Edit Staff';
        $data['editstaff'] = Staff::findOrFail($id);
        $data['countries'] = country::select('id', 'name')->get();
        $data['states'] = state::select('id', 'name')->get();
        $data['cities'] = city::select('id', 'name')->get();
        $data['teams'] = TeamMember::select('id', 'teamname')->get();
        $data['companies'] = Company::where('status', 1)->get();
        $data['departments'] = Department::where('status', 1)->get();
        $data['designations'] = Designation::where('status', 1)->get();
        $data['roles'] = Role::where('status', 1)->get();
        $data['staffEducationDocuments'] = StaffEducationDocument::where('user_id', $data['editstaff']->user_id)->get();
        return view('admin.staff.edit', $data);
    }
    public function edit(string $id)
    {
        $data['title'] = 'Edit Staff';
        $data['editstaff'] = Staff::findOrFail($id);
        $data['countries'] = country::select('id', 'name')->get();
        $data['states'] = state::select('id', 'name')->get();
        $data['cities'] = city::select('id', 'name')->get();
        $data['companies'] = Company::where('status', 1)->get();
        $data['departments'] = Department::where('status', 1)->get();
        $data['designations'] = Designation::where('status', 1)->get();
        $data['roles'] = Role::where('status', 1)->get();
        $data['staffEducationDocuments'] = StaffEducationDocument::where('user_id', $data['editstaff']->user_id)->get();
        return view('admin.staff.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStaffRequeat $request, string $id)
    {
        // dd($request->all());
        DB::beginTransaction();

        try {
            $user = User::findOrFail($id);
            $staff = Staff::where('user_id', $user->id)->first();
            // Upload or replace files
            $iconPath = $request->hasFile('icon') ? $this->uploadOrReplaceFile($request->file('icon'), 'admin', $user->icon) : $user->icon;
            $aadharPath = $request->hasFile('aadhar') ? $this->uploadOrReplaceFile($request->file('aadhar'), 'personaldocument', $staff->aadhar_certificate) : $staff->aadhar_certificate;
            $pancardPath = $request->hasFile('pancard') ? $this->uploadOrReplaceFile($request->file('pancard'), 'personaldocument', $staff->pan_certificate) : $staff->pan_certificate;
            $domicilePath = $request->hasFile('domicile') ? $this->uploadOrReplaceFile($request->file('domicile'), 'personaldocument', $staff->domicile) : $staff->domicile;
            $bankdoc1Path = $request->hasFile('bankdoc1') ? $this->uploadOrReplaceFile($request->file('bankdoc1'), 'bankdocument', $staff->bankdoc1) : $staff->bankdoc1;
            $bankdoc2Path = $request->hasFile('bankdoc2') ? $this->uploadOrReplaceFile($request->file('bankdoc2'), 'bankdocument', $staff->bankdoc2) : $staff->bankdoc2;
            $experienceletterPath = $request->hasFile('experience_letter') ? $this->uploadOrReplaceFile($request->file('experience_letter'), 'companydocument', $staff->experience_letter) : $staff->experience_letter;
            $offerletterPath = $request->hasFile('offer_letter') ? $this->uploadOrReplaceFile($request->file('offer_letter'), 'companydocument', $staff->offer_letter) : $staff->offer_letter;
            $revealingletterPath = $request->hasFile('revealing_letter') ? $this->uploadOrReplaceFile($request->file('revealing_letter'), 'companydocument', $staff->revealing_letter) : $staff->revealing_letter;
            $joiningletterPath = $request->hasFile('joining_letter') ? $this->uploadOrReplaceFile($request->file('joining_letter'), 'companydocument', $staff->joining_letter) : $staff->joining_letter;

            // Update User Information
            $user->name = $request->first_name . ' ' . ($request->last_name ?? '');
            $user->email = $request->email;
            // $user->password = $request->has('password') ? bcrypt($request->password) : $user->password;
            $user->mobile = $request->mobile;
            $user->address = $request->address;
            $user->icon = $iconPath ?? $user->icon;
            $user->assignRole($request->role_id); // Update role if needed
            $user->save();

            // Update Staff Information
            $staff->first_name = $request->first_name;
            $staff->last_name = $request->last_name ?? '';
            $staff->email = $request->email;
            // $staff->password = $request->has('password') ? bcrypt($request->password) : $staff->password;
            $staff->mobile = $request->mobile;
            $staff->alternate_mobile = $request->alternate_mobile ?? '';
            $staff->gender = $request->gender;
            $staff->dob = $request->dob ?? '';
            $staff->marital_status = $request->marital_status;
            $staff->p_country = $request->pcountry_id;
            $staff->p_state = $request->pstate_id;
            $staff->p_city = $request->pcity_id;
            $staff->p_pincode = $request->permanent_pincode;
            $staff->p_address = $request->permanentaddress;
            $staff->r_country = $request->country_id;
            $staff->r_state = $request->state_id;
            $staff->r_city = $request->city_id;
            $staff->r_pincode = $request->pincode;
            $staff->r_address = $request->address;
            $staff->company_id = $request->company_id;
            $staff->department_id = $request->department_id;
            $staff->designation_id = $request->designation_id;
            $staff->team_id = $request->team_id ?? '';
            $staff->role_id = $request->role_id;
            $staff->joining_date = $request->joindate;
            $staff->confirmation_date = $request->confirmationdate;
            $staff->exit_date = $request->exitdate ?? '';
            $staff->icon = $iconPath ?? $staff->icon;
            $staff->aadhar_number = $request->aadharnumber ?? '';
            $staff->aadhar_certificate = $aadharPath ?? $staff->aadhar_certificate;
            $staff->pan_number = $request->pannumber ?? '';
            $staff->pan_certificate = $pancardPath ?? $staff->pan_certificate;
            $staff->domicile = $domicilePath ?? $staff->domicile;
            $staff->employee_category = $request->employee_category;
            $staff->experience_letter = $experienceletterPath ?? $staff->experience_letter;
            $staff->offer_letter = $offerletterPath ?? $staff->offer_letter;
            $staff->revealing_letter = $revealingletterPath ?? $staff->revealing_letter;
            $staff->joining_letter = $joiningletterPath ?? $staff->joining_letter;
            $staff->bankname = $request->bankname;
            $staff->accountnumber = $request->accountnumber;
            $staff->ifsccode = $request->ifsccode;
            $staff->bankaddress = $request->bankaddress;
            $staff->bankdoc1 = $bankdoc1Path ?? $staff->bankdoc1;
            $staff->bankdoc2 = $bankdoc2Path ?? $staff->bankdoc2;
            $staff->save();

            // // Step 3: Update StaffEducationDocuments if any
            // if ($request->hasFile('certificate')) {
            //     $documentTypes = $request->document_type;
            //     $documentNames = $request->document_name;
            //     foreach ($request->file('certificate') as $key => $file) {
            //         $path = $this->uploadOrReplaceFile($file, 'educationdocument');
            //         $doc = new StaffEducationDocument();
            //         $doc->user_id = $user->id;
            //         $doc->document_type = $documentTypes[$key];
            //         $doc->document_name = $documentNames[$key] ?? '';
            //         $doc->certificate = $path;
            //         $doc->save();
            //     }
            // }
            // Fetch existing documents for comparison
            $existingDocs = StaffEducationDocument::where('user_id', $user->id)->get();
            $processedDocIds = [];
            
            if ($request->has('document_type')) {
                foreach ($request->document_type as $key => $type) {
                    $docName = $request->document_name[$key] ?? '';
                    $certificateFile = $request->file('certificate')[$key] ?? null;
            
                    // Check if this type + name exists
                    $existing = $existingDocs->first(function ($doc) use ($type, $docName) {
                        return $doc->document_type === $type && $doc->document_name === $docName;
                    });
            
                    if ($existing) {
                        // Update certificate if new file uploaded
                        if ($certificateFile) {
                            $existing->certificate = $this->uploadOrReplaceFile($certificateFile, 'educationdocument', $existing->certificate);
                        }
            
                        $existing->document_type = $type;
                        $existing->document_name = $docName;
                        $existing->save();
                        $processedDocIds[] = $existing->id;
                    } else {
                        // Create new document
                        $doc = new StaffEducationDocument();
                        $doc->user_id = $user->id;
                        $doc->document_type = $type;
                        $doc->document_name = $docName;
                        $doc->certificate = $certificateFile ? $this->uploadOrReplaceFile($certificateFile, 'educationdocument') : '';
                        $doc->save();
                        $processedDocIds[] = $doc->id;
                    }
                }
            }
            
            // Optionally delete old records that weren't processed
            StaffEducationDocument::where('user_id', $user->id)
                ->whereNotIn('id', $processedDocIds)
                ->delete();
            
            DB::commit();
            Session::flash('success', 'Staff updated successfully!');
            return redirect()->route('admin.staff.index');
        } catch (\Exception $e) {
            DB::rollBack();

            Session::flash('error', 'Failed to update staff: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function deleteUploadedFiles($paths = [])
    {
        foreach ($paths as $path) {
            if (!empty($path) && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
