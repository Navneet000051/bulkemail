<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\TemplatesettingsDataTable;
use App\Http\Controllers\Controller;
use App\Models\TemplateSetting;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;
use League\Uri\UriTemplate\Template;
use Illuminate\Support\Facades\Storage;

class TemplateSettingController extends Controller
{
    public static function middleware(): array
    {

        return [
            new Middleware('permission:view_template-settings', only: ['index']),
            new Middleware('permission:add_template-settings', only: ['create', 'store']),
            new Middleware('permission:edit_template-settings', only: ['edit', 'update']),
            new Middleware('permission:delete_template-settings', only: ['destroy']),
        ];
    }

    public function index(TemplatesettingsDataTable $datatable)
    {
        $data['title'] = 'Template Settings';
        return $datatable->render('admin.templatesetting.index', $data);
    }
 public function getTemplateData($id)
    {
        $template = TemplateSetting::findOrFail($id);
        return response()->json([
            'templatedata' => $template->templatedata
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['title'] = 'Add Template Settings';
        return view('admin.templatesetting.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store1(Request $request)
    {
        $request->validate([
            'templatetype' => 'required',
            'templatedata' => 'required',
        ]);

        TemplateSetting::create($request->all());

        return redirect()->route('admin.templatesettings.index')->with('success', 'Template Setting Created Successfully');
    }



public function store(Request $request)
{
    $request->validate([
        'templatetype'    => 'required|max:50',
        'templatesubject' => 'required',
        'templatedata'    => 'required',
        'templatemedia'   => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,pdf,docx|max:2048',
    ]);

    $data = $request->only(['templatetype', 'templatesubject', 'templatedata']);

    // ✅ Handle optional media upload
    if ($request->hasFile('templatemedia')) {
        $file = $request->file('templatemedia');
        $path = $file->store('newsletter', 'public');
        $data['templatemedia'] = $path;
    }

    TemplateSetting::create($data);

    return redirect()
        ->route('admin.templatesettings.index')
        ->with('success', 'Template Setting Created Successfully');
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
        $data['title'] = 'Edit Template Settings';
        $data['templatesetting'] = TemplateSetting::find($id);
        return view('admin.templatesetting.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update1(Request $request, string $id)
    {
        $request->validate([
            'templatetype' => 'required',
            'templatedata' => 'required',
            'templatesubject' => 'required',
            'templatemedia' => 'required',
        ]);
        TemplateSetting::find($id)->update($request->all());
        return redirect()->route('admin.templatesettings.index')->with('success', 'Template Setting Updated Successfully');
    }
public function update(Request $request, string $id)
{
    $request->validate([
        'templatetype' => 'required',
        'templatedata' => 'required',
        'templatesubject' => 'required',
        'templatemedia' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,pdf,docx',
    ]);

    $templateSetting = TemplateSetting::findOrFail($id);

    // Prepare data for update
    $data = $request->only(['templatetype', 'templatedata', 'templatesubject']);

    // ✅ Handle file upload
    if ($request->hasFile('templatemedia')) {
        $file = $request->file('templatemedia');
        $path = $file->store('newsletter', 'public');

        // Delete old file if exists
        if ($templateSetting->templatemedia) {
            Storage::disk('public')->delete($templateSetting->templatemedia);
        }

        $data['templatemedia'] = $path;
    } else {
        // keep the old file path if no new file uploaded
        $data['templatemedia'] = $templateSetting->templatemedia;
    }

    // ✅ Update record
    $templateSetting->update($data);

    return redirect()
        ->route('admin.templatesettings.index')
        ->with('success', 'Template Setting Updated Successfully');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
