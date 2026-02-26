<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\SignatureSettingDataTable;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class SignatureSettingController extends Controller implements HasMiddleware
{
    public function __construct() {}
    public static function middleware(): array
    {

        return [
            new Middleware('permission:view_signature-settings', only: ['index']),
            new Middleware('permission:add_signature-settings', only: ['create', 'store']),
            new Middleware('permission:edit_signature-settings', only: ['edit', 'update']),
            new Middleware('permission:delete_signature-settings', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(SignatureSettingDataTable $dataTable)
    {
        $data['title'] = 'Signature Settings';
        return $dataTable->render("admin.signaturesetting.index", $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['title'] = 'Create Signature Setting';
        return view("admin.signaturesetting.create", $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
