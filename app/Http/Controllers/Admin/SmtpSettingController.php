<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\DataTables\SmtpsettingsDataTable;
use App\Models\Smtpsetting;
use Dflydev\DotAccessData\Data;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class SmtpSettingController extends Controller implements HasMiddleware
{
    /**
     * Display a listing of the resource.
     */
      public function __construct() {}
    public static function middleware(): array
    {

        return [
            new Middleware('permission:view_smtp-settings', only: ['index']),
            new Middleware('permission:add_smtp-settings', only: ['create', 'store']),
            new Middleware('permission:edit_smtp-settings', only: ['edit', 'update']),
            new Middleware('permission:delete_smtp-settings', only: ['destroy']),
        ];
    }

      public function index(SmtpsettingsDataTable $datatable)
    {
        $data['title'] = 'SMTP Settings';
        return $datatable->render('admin.smtpsetting.index', $data);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['title'] = 'Add SMTP Settings';
        return view('admin.smtpsetting.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
              $request->validate([
                'mail_mailer' => 'required',
            'mail_host' => 'required',
            'mail_port' => 'required|integer',
            'mail_username' => 'required|email',
            'mail_password' => 'required|string',
            'mail_encryption' => 'required|string',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required',
            'mail_cc' => 'required',
            'mail_bcc' => 'required',
        ]);
        // $data = new Data($request->all());
        // $data->put('status', 1);
  Smtpsetting::create($request->all());

        return redirect()->route('admin.smtpsettings.index')->with('success', 'SMTP Setting Created Successfully');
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
       $data['title'] = 'Edit SMTP Settings';
        $data['smtpsetting'] = Smtpsetting::find($id);
        return view('admin.smtpsetting.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'mail_mailer' => 'required',
            'mail_host' => 'required',
            'mail_port' => 'required|integer',
            'mail_username' => 'required|email',
            'mail_password' => 'required|string',
            'mail_encryption' => 'required|string',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required',
            'mail_cc' => 'required',
            'mail_bcc' => 'required',    
        ]);
        Smtpsetting::find($id)->update($request->all());
        return redirect()->route('admin.smtpsettings.index')->with('success', 'SMTP Setting Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
