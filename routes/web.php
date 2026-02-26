<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ForgotPasswordController;
use App\Http\Controllers\Admin\changeStatusController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\deleteController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\DesignationController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SignatureSettingController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\MailController;
use App\Http\Controllers\Admin\SmtpSettingController;
use App\Http\Controllers\Admin\TemplateSettingController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'index'])->name('login');

Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('admin.guest')->group(function () {
        Route::get('/', [AuthController::class, 'index'])->name('login');

        Route::post('/', [AuthController::class, 'login'])->name('logindata');
        Route::get('forget-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('forget.password.get');

        Route::post('forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post');

        Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');

        Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');
    });

    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/adminprofile', [AdminController::class, 'adminprofile'])->name('adminprofile');
        Route::get('/logout', [AdminController::class, 'logout'])->name('logout');
        Route::post('/adminprofile', [AdminController::class, 'adminprofile'])->name('updateProfileImg');
        Route::patch('/adminprofile', [AdminController::class, 'adminprofile'])->name('updateProfile');
        Route::post('/changeStatus', [changeStatusController::class, 'changeStatus'])->name('changeStatus');
        Route::get('/changePassword', [AdminController::class, 'changePasswordShow'])->name('changePassword');
        Route::put('/changePassword', [AdminController::class, 'changePassword'])->name('changePassworddata');
        Route::delete('/deleteData', [deleteController::class, 'destroy'])->name('DeleteData');

        // company section ==================================================

        Route::resource('/company', CompanyController::class)->middleware('permission:view_company');


        // department section =============================================
        Route::resource('/department', DepartmentController::class)->middleware('permission:view_departments');
        Route::get('/get-departments', [DepartmentController::class, 'getDepartments'])->name('getDepartments');

        // designation section =============================================
        Route::resource('/designation', DesignationController::class)->middleware('permission:view_designation');
        Route::get('get-designations', [DesignationController::class, 'getDesignations'])->name('getDesignations');


        // city section =======================================================================
        Route::get('get-cities', [CityController::class, 'getCities'])->name('getCities');

        // state section =======================================================================
        Route::get('get-states', [StateController::class, 'getStates'])->name('getStates');

        // designation section =============================================
        Route::resource('/role', RoleController::class)->middleware('permission:view_roles');
        Route::post('check-role-name', [RoleController::class, 'checkRoleName'])->name('checkRoleName')->middleware('permission:view_roles');

        Route::get('/rolepermissions/{id}', [RoleController::class, 'show'])->name('rolepermissions.show')->middleware('permission:view_role-permission');

        Route::post('/rolepermissions', [RoleController::class, 'rolePermissions'])->name('rolepermissions.store')->middleware('permission:add_role-permission');

        // staff section =============================================
        Route::resource('/staff', StaffController::class)->middleware('permission:view_staffs');

       
        // city section =======================================================================
        Route::get('get-cities', [CityController::class, 'getCities'])->name('getCities');

        // city section =======================================================================
        Route::get('get-states', [StateController::class, 'getStates'])->name('getStates');

        // client section =======================================================================
        Route::get('publicationclients', [MailController::class, 'publicationClients'])->name('publication-clients.index')->middleware('permission:view_publication-clients');
         Route::get('klfclients', [MailController::class, 'klfClients'])->name('klf-clients.index')->middleware('permission:view_klf-clients');
        Route::get('capitalclients', [MailController::class, 'capitalClients'])->name('capital-clients.index')->middleware('permission:view_capital-clients');
        Route::get('prodigyproclients', [MailController::class, 'prodigyproClients'])->name('prodigypro-clients.index')->middleware('permission:view_prodigypro-clients');
        Route::get('prodigypronewsletters', [MailController::class, 'prodigyproNewsletterclients'])->name('prodigypro-newsletters.index')->middleware('permission:view_prodigypro-newsletters');
      
      
        Route::post('capitalclients', [MailController::class, 'saveCapitalClients'])->name('capital-clients')->middleware('permission:add_capital-clients');
        Route::post('publicationclients', [MailController::class, 'savePublicationClients'])->name('publication-clients')->middleware('permission:add_publication-clients');
        Route::post('klfclients', [MailController::class, 'saveKlfClients'])->name('klf-clients')->middleware('permission:add_klf-clients');
        Route::post('prodigyproclients', [MailController::class, 'saveProdigyproClients'])->name('prodigypro-clients')->middleware('permission:add_prodigypro-clients');
        Route::post('prodigypronewsletters', [MailController::class, 'saveProdigyproNewsletter'])->name('prodigypro-newsletters')->middleware('permission:add_prodigypro-newsletters');
       
        Route::post('publicationclients/import', [MailController::class, 'publicationClientsImport'])->name('publication-clients.import')->middleware('permission:add_publication-clients');
        Route::post('klfclients/import', [MailController::class, 'klfClientsImport'])->name('klf-clients.import')->middleware('permission:add_klf-clients');
        Route::post('capitalclients/import', [MailController::class, 'capitalClientsImport'])->name('capital-clients.import')->middleware('permission:add_capital-clients');
        Route::post('prodigyproclients/import', [MailController::class, 'prodigyproClientsImport'])->name('prodigypro-clients.import')->middleware('permission:add_prodigypro-clients');
        Route::post('prodigypronewsletters/import', [MailController::class, 'prodigyproNewsletterImport'])->name('prodigypro-newsletters.import')->middleware('permission:add_prodigypro-newsletters');
        
        Route::get('capitalclients/export', [MailController::class, 'capitalClientExport'])->name('capital-clients.export')->middleware('permission:view_capital-clients');
        Route::get('publicationclients/export', [MailController::class, 'publicationClientExport'])->name('publication-clients.export')->middleware('permission:view_publication-clients');
        Route::get('klfclients/export', [MailController::class, 'klfClientExport'])->name('klf-clients.export')->middleware('permission:view_klf-clients');
        Route::get('prodigyproclients/export', [MailController::class, 'prodigyproClientExport'])->name('prodigypro-clients.export')->middleware('permission:view_prodigypro-clients');
        Route::get('prodigypronewsletters/export', [MailController::class, 'prodigyproNewsletterExport'])->name('prodigypro-newsletters.export')->middleware('permission:view_prodigypro-newsletters');



        Route::resource('/smtpsettings', SmtpSettingController::class)->middleware('permission:view_smtp-settings');
        Route::resource('/signaturesettings', SignatureSettingController::class)->middleware('permission:view_signature-settings');
        Route::resource('/templatesettings', TemplateSettingController::class)->middleware('permission:view_template-settings');
	Route::get('/template-data/{id}', [TemplateSettingController::class, 'getTemplateData'])->name('get-template-data');

        // change password =================================================
        Route::get('/changePassword', [AdminController::class, 'changePasswordShow'])->name('changePassword');
        Route::put('/changePassword', [AdminController::class, 'changePassword'])->name('changePassworddata');


        // Delete Data =================================================

        Route::delete('/deleteData', [deleteController::class, 'destroy'])->name('DeleteData');
    });
});
