<?php

namespace App\Http\Controllers\Admin;

use App\Exports\CapitalClientExport;
use App\Exports\KlfClientExport;
use App\Exports\ProdigyproClientExport;
use App\Exports\ProdigyProNewsletterExport;
use App\Exports\PublicationClientExport;
use App\Http\Controllers\Controller;
use App\Imports\CapitalClientImport;
use App\Imports\KlfClientImport;
use App\Imports\ProdigyproClientImport;
use App\Imports\ProdigyProNewsletterImport;
use App\Imports\PublicationClientImport;
use App\Models\CapitalClient;
use App\Models\TemplateSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\FakeMail;
use App\Models\KlfClient;
use App\Models\ProdigyproClient;
use App\Models\ProdigyProNewsletter;
use App\Models\PublicationClient;
use App\Models\Smtpsetting;
use App\Models\Staff;
use Carbon\Carbon;
use Dflydev\DotAccessData\Data;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;
use Yajra\DataTables\Contracts\DataTable;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Blade;

class MailController extends Controller
{
    /**
     * List of disposable email domains
     */
    public function publicationClients(Request $request)
    {
        $title = 'Publication Clients';
        $data['title'] = $title;

        $status = $request->query('status'); // e.g., ?status=1

        $query = PublicationClient::with('template');

        if ($status !== null && in_array($status, ['0', '1', '2'])) {
            $query->where('status', $status);
        }

        $publicationclients = $query->get();
        $data['publicationclients'] = $publicationclients;

        return view('admin.clientmanagement.publicationclients', $data);
    }
    public function capitalClients(Request $request)
    {
        $title = 'Capital Clients';
        $data['title'] = $title;
        $status = $request->query('status'); // e.g., ?status=1

        $query = CapitalClient::with('template');

        if ($status !== null && in_array($status, ['0', '1', '2'])) {
            $query->where('status', $status);
        }

        $capitalclients = $query->get();
        $data['capitalclients'] = $capitalclients;
        return view('admin.clientmanagement.capitalclients', $data);
        // return view('admin.clientmanagement.old_capitalclients', $data);
    }
    public function prodigyproNewsletterclients1(Request $request)
    {
        $title = 'ProdigyPro Newsletter Clients';
        $data['title'] = $title;

        $status = $request->query('status'); // e.g., ?status=1

        // Load template relationship also
        $query = ProdigyProNewsletter::query();

        if ($status !== null && in_array($status, ['0', '1', '2'])) {
            $query->where('status', $status);
        }

        $prodigypronewsletterclients = $query->get();

        $data['prodigypronewsletterclients'] = $prodigypronewsletterclients;

        return view('admin.clientmanagement.prodigypronewsletterclients', $data);
    }

public function prodigyproNewsletterClients(Request $request)
{
    $data['title'] = 'ProdigyPro Newsletter Clients';

      $status = $request->query('status'); // e.g., ?status=1

        // Load template relationship also
        $query = ProdigyProNewsletter::query();

        if ($status !== null && in_array($status, ['0', '1', '2'])) {
            $query->where('status', $status);
        }

    // ? Select ONLY required columns
    $data['prodigypronewsletterclients'] = $query
        ->select('id', 'name', 'email', 'mobile', 'rmname', 'status')
        ->orderBy('id', 'desc')
        ->paginate(2000); // recommended for admin list

    return view('admin.clientmanagement.prodigypronewsletterclients', $data);
}


    public function ProdigyproClients(Request $request)
    {
        $title = 'Prodigypro Clients';
        $data['title'] = $title;
        $status = $request->query('status'); // e.g., ?status=1

        $query = ProdigyproClient::with('template');

        if ($status !== null && in_array($status, ['0', '1', '2'])) {
            $query->where('status', $status);
        }

        $prodigyproclients = $query->get();
        $data['prodigyproclients'] = $prodigyproclients;
        return view('admin.clientmanagement.prodigyproclients', $data);
    }

    public function klfClients(Request $request)
    {
        $title = 'KLF Clients';
        $data['title'] = $title;

        $status = $request->query('status'); // e.g., ?status=1

        $query = KlfClient::with('template');

        if ($status !== null && in_array($status, ['0', '1', '2'])) {
            $query->where('status', $status);
        }

        $klfclients = $query->get();
        $data['klfclients'] = $klfclients;

        return view('admin.clientmanagement.klfclients', $data);
    }

    public function publicationClientsImport(Request $request)
    {
        $request->validate([
            'file'        => 'required|file|max:2048|mimes:xlsx,xls,csv',
        ]);

        // Pass template_id to import class (same as newsletter logic)
        $import = new PublicationClientImport($request->template_id);

        try {
            Excel::import($import, $request->file('file'));
        } catch (ValidationException $e) {

            $failures = $e->failures();

            foreach ($failures as $failure) {
                Log::error('Row ' . $failure->row() . ' failed: ' . implode(',', $failure->errors()));
            }

            return back()->with('error', 'Validation failed. Check logs for details.');
        }

        // No new rows added
        if ($import->importedCount === 0) {
            return back()->with('error', 'You are trying to upload duplicate Excel. No new clients were added.');
        }

        // Duplicate emails found
        if (!empty($import->duplicates)) {
            return back()->with('warning', 'Some duplicate emails were skipped.');
        }
        return back()->with('success', 'Clients imported successfully.');
    }

    public function klfClientsImport(Request $request)
    {

        $request->validate([
            'file'        => 'required|file|max:2048|mimes:xlsx,xls,csv',
        ]);

        // Pass template_id to import class (same as newsletter logic)
        $import = new KlfClientImport($request->template_id);

        try {
            Excel::import($import, $request->file('file'));
        } catch (ValidationException $e) {

            $failures = $e->failures();

            foreach ($failures as $failure) {
                Log::error('Row ' . $failure->row() . ' failed: ' . implode(',', $failure->errors()));
            }

            return back()->with('error', 'Validation failed. Check logs for details.');
        }

        // No new rows added
        if ($import->importedCount === 0) {
            return back()->with('error', 'You are trying to upload duplicate Excel. No new clients were added.');
        }

        // Duplicate emails found
        if (!empty($import->duplicates)) {
            return back()->with('warning', 'Some duplicate emails were skipped.');
        }
        return back()->with('success', 'Clients imported successfully.');
    }
    public function capitalClientsImport(Request $request)
    {
        $request->validate([
            'file'        => 'required|file|max:2048|mimes:xlsx,xls,csv',
        ]);

        // Pass template_id to import class (same as newsletter logic)
        $import = new CapitalClientImport($request->template_id);

        try {
            Excel::import($import, $request->file('file'));
        } catch (ValidationException $e) {

            $failures = $e->failures();

            foreach ($failures as $failure) {
                Log::error('Row ' . $failure->row() . ' failed: ' . implode(',', $failure->errors()));
            }

            return back()->with('error', 'Validation failed. Check logs for details.');
        }

        // No new rows added
        if ($import->importedCount === 0) {
            return back()->with('error', 'You are trying to upload duplicate Excel. No new clients were added.');
        }

        // Duplicate emails found
        if (!empty($import->duplicates)) {
            return back()->with('warning', 'Some duplicate emails were skipped.');
        }


        return back()->with('success', 'Clients imported successfully.');
    }

    public function prodigyproClientsImport(Request $request)
    {
        $request->validate([
            'file'        => 'required|file|max:2048|mimes:xlsx,xls,csv',
        ]);

        // Pass template_id to import class (same as newsletter logic)
        $import = new ProdigyproClientImport($request->template_id);

        try {
            Excel::import($import, $request->file('file'));
        } catch (ValidationException $e) {

            $failures = $e->failures();

            foreach ($failures as $failure) {
                Log::error('Row ' . $failure->row() . ' failed: ' . implode(',', $failure->errors()));
            }

            return back()->with('error', 'Validation failed. Check logs for details.');
        }

        // No new rows added
        if ($import->importedCount === 0) {
            return back()->with('error', 'You are trying to upload duplicate Excel. No new clients were added.');
        }

        // Duplicate emails found
        if (!empty($import->duplicates)) {
            return back()->with('warning', 'Some duplicate emails were skipped.');
        }

        return back()->with('success', 'Clients imported successfully.');
    }

    public function prodigyproNewsletterImport(Request $request)
    {
        $request->validate([
            'file'        => 'required|file|max:2048|mimes:xlsx,xls,csv',
        ]);

        // Pass template_id to import class (same as newsletter logic)
        $import = new ProdigyProNewsletterImport($request->template_id);

        try {
            Excel::import($import, $request->file('file'));
        } catch (ValidationException $e) {

            $failures = $e->failures();

            foreach ($failures as $failure) {
                Log::error('Row ' . $failure->row() . ' failed: ' . implode(',', $failure->errors()));
            }

            return back()->with('error', 'Validation failed. Check logs for details.');
        }

        // No new rows added
        if ($import->importedCount === 0) {
            return back()->with('error', 'You are trying to upload duplicate Excel. No new clients were added.');
        }

        // Duplicate emails found
        if (!empty($import->duplicates)) {
            return back()->with('warning', 'Some duplicate emails were skipped.');
        }


        return back()->with('success', 'Clients imported successfully.');
    }

    public function capitalClientExport()
    {
        return Excel::download(new CapitalClientExport(), 'capitalclients.xlsx');
    }

public function publicationClientExport()
    {
        return Excel::download(new PublicationClientExport(), 'publicationclients.xlsx');
    }
    
    public function klfClientExport()
    {
        return Excel::download(new KlfClientExport(), 'klfclients.xlsx');
    }
    public function prodigyproClientExport()
    {
        return Excel::download(new ProdigyproClientExport(), 'prodigyproclients.xlsx');
    }

    public function prodigyproNewsletterExport()
    {
        return Excel::download(new ProdigyProNewsletterExport(), 'prodigypronewsletterclients.xlsx');
    }

    protected $disposableDomains = [
        'mailinator.com',
        'tempmail.com',
        '10minutemail.com',
        'guerrillamail.com',
        'trashmail.com',
        'fakeinbox.com',
        'getnada.com',
        'yopmail.com',
        'sharklasers.com'
    ];

    protected $fakePatterns = [
        '/^test/',              // starts with "test"
        '/^123/',               // starts with "123"
        '/^[0-9]+$/',           // only numbers
        '/^abc/',               // starts with "abc"
        '/fake/',               // contains "fake"
        '/dummy/',              // contains "dummy"
        '/^sample/',            // starts with "sample"
        '/no[-_]?reply/',       // no-reply, noreply, no_reply
    ];

    // public function savePublicationClients(Request $request)
    // {


    //     $request->validate([
    //         'user_ids' => 'required|array|min:1',
    //     ]);

    //     $publicationclients = PublicationClient::whereIn('id', $request->user_ids)->get();

    //     foreach ($publicationclients as $client) {
    //         $email = $client->email;

    //         // ✅ 1. Invalid email format
    //         if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    //             $this->storeFake($client, 'Invalid email format');
    //             continue;
    //         }

    //         // ✅ 2. Disposable domain check
    //         if ($this->isDisposable($email)) {
    //             $this->storeFake($client, 'Disposable email domain');
    //             continue;
    //         }

    //         // ✅ 3. MX Record validation
    //         if (!$this->hasValidMX($email)) {
    //             $this->storeFake($client, 'Invalid email domain (no MX record)');
    //             continue;
    //         }

    //         // ✅ 4. Local-part fake pattern check
    //         if ($this->matchesFakePattern($email)) {
    //             $this->storeFake($client, 'Suspicious local-part in email');
    //             continue;
    //         }

    //         // ✅ 5. Try sending mail
    //         try {
    //             Mail::send('emails.publicationMail', [
    //                 'name' => $client->name,
    //                 'body' => 'This is for testing email using SMTP.',
    //             ], function ($message) use ($client) {
    //                 $message->to($client->email)
    //                     // ->cc('namratarai191@gmail.com')
    //                     ->bcc('namratabfcsofttech@gmail.com')
    //                     ->subject("We're Listening - Escalation Matrix");
    //             });

    //             $client->status = 1;
    //             $client->save();
    //         } catch (\Exception $e) {
    //             $this->storeFake($client, 'SMTP Exception: ' . $e->getMessage());
    //             Log::error("Mail to {$email} failed: " . $e->getMessage());
    //         }
    //     }

    //     return response()->json([
    //         'status' => 'success',
    //         'message' => 'Bulk mailing completed. Some emails may have failed.',
    //     ]);
    // }

    // public function saveKlfClients(Request $request)
    // {


    //     $request->validate([
    //         'user_ids' => 'required|array|min:1',
    //     ]);

    //     $klfclients = KlfClient::whereIn('id', $request->user_ids)->get();

    //     foreach ($klfclients as $client) {
    //         $email = $client->email;

    //         // ✅ 1. Invalid email format
    //         if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    //             $this->storeFake($client, 'Invalid email format');
    //             continue;
    //         }

    //         // ✅ 2. Disposable domain check
    //         if ($this->isDisposable($email)) {
    //             $this->storeFake($client, 'Disposable email domain');
    //             continue;
    //         }

    //         // ✅ 3. MX Record validation
    //         if (!$this->hasValidMX($email)) {
    //             $this->storeFake($client, 'Invalid email domain (no MX record)');
    //             continue;
    //         }

    //         // ✅ 4. Local-part fake pattern check
    //         if ($this->matchesFakePattern($email)) {
    //             $this->storeFake($client, 'Suspicious local-part in email');
    //             continue;
    //         }

    //         // ✅ 5. Try sending mail
    //         try {
    //             Mail::send('emails.klfMail', [
    //                 'name' => $client->name,
    //                 'body' => 'This is for testing email using SMTP.',
    //             ], function ($message) use ($client) {
    //                 $message->to($client->email)
    //                     // ->cc('namratarai191@gmail.com')
    //                     ->bcc('namratabfcsofttech@gmail.com')
    //                     ->subject("An Invitation to the Fourth Edition of the Koshala Literature Festival");
    //             });

    //             $client->status = 1;
    //             $client->save();
    //         } catch (\Exception $e) {
    //             $this->storeFake($client, 'SMTP Exception: ' . $e->getMessage());
    //             Log::error("Mail to {$email} failed: " . $e->getMessage());
    //         }
    //     }

    //     return response()->json([
    //         'status' => 'success',
    //         'message' => 'Bulk mailing completed. Some emails may have failed.',
    //     ]);
    // }

    // public function saveCapitalClients(Request $request)
    // {
    //     $request->validate([
    //         'user_ids' => 'required|array|min:1',
    //     ]);

    //     $capitalclients = CapitalClient::whereIn('id', $request->user_ids)->get();

    //     foreach ($capitalclients as $client) {
    //         $email = $client->email;

    //         // ✅ 1. Invalid email format
    //         if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    //             $this->storeFake($client, 'Invalid email format');
    //             continue;
    //         }

    //         // ✅ 2. Disposable domain check
    //         if ($this->isDisposable($email)) {
    //             $this->storeFake($client, 'Disposable email domain');
    //             continue;
    //         }

    //         // ✅ 3. MX Record validation
    //         if (!$this->hasValidMX($email)) {
    //             $this->storeFake($client, 'Invalid email domain (no MX record)');
    //             continue;
    //         }

    //         // ✅ 4. Local-part fake pattern check
    //         if ($this->matchesFakePattern($email)) {
    //             $this->storeFake($client, 'Suspicious local-part in email');
    //             continue;
    //         }

    //         // ✅ 5. Try sending mail
    //         try {
    //             Mail::send('emails.capitalMail', [
    //                 'name' => $client->name,
    //                 'body' => 'We\'re Listening - Escalation Matrix',
    //             ], function ($message) use ($client) {
    //                 $message->to($client->email)
    //                     // ->cc('namratarai191@gmail.com')
    //                     ->bcc('namratabfcsofttech@gmail.com')
    //                     ->subject("We're Listening - Escalation Matrix");
    //             });

    //             $client->status = 1;
    //             $client->save();
    //         } catch (\Exception $e) {
    //             $this->storeFake($client, 'SMTP Exception: ' . $e->getMessage());
    //             Log::error("Mail to {$email} failed: " . $e->getMessage());
    //         }
    //     }

    //     return response()->json([
    //         'status' => 'success',
    //         'message' => 'Bulk mailing completed. Some emails may have failed.',
    //     ]);
    // }


    // public function saveProdigyproClients(Request $request)
    // {
    //     $request->validate([
    //         'user_ids' => 'required|array|min:1',
    //     ]);

    //     $prodigyproclients = ProdigyproClient::whereIn('id', $request->user_ids)->get();

    //     foreach ($prodigyproclients as $client) {
    //         $email = $client->email;

    //         // ✅ 1. Invalid email format
    //         if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    //             $this->storeFake($client, 'Invalid email format');
    //             continue;
    //         }

    //         // ✅ 2. Disposable domain check
    //         if ($this->isDisposable($email)) {
    //             $this->storeFake($client, 'Disposable email domain');
    //             continue;
    //         }

    //         // ✅ 3. MX Record validation
    //         if (!$this->hasValidMX($email)) {
    //             $this->storeFake($client, 'Invalid email domain (no MX record)');
    //             continue;
    //         }

    //         // ✅ 4. Local-part fake pattern check
    //         if ($this->matchesFakePattern($email)) {
    //             $this->storeFake($client, 'Suspicious local-part in email');
    //             continue;
    //         }

    //         // ✅ 5. Try sending mail
    //         try {
    //             Mail::send('emails.prodigyproMail', [
    //                 'name' => $client->name,
    //                 'body' => 'Your Prodigy Pro Experience is About to Get a Makeover!',
    //             ], function ($message) use ($client) {
    //                 $message->to($client->email)
    //                     // ->cc('namratarai191@gmail.com')
    //                     ->bcc('namratabfcsofttech@gmail.com')
    //                     ->subject("Your Prodigy Pro Experience is About to Get a Makeover!");
    //             });

    //             $client->status = 1;
    //             $client->save();
    //         } catch (\Exception $e) {
    //             $this->storeFake($client, 'SMTP Exception: ' . $e->getMessage());
    //             Log::error("Mail to {$email} failed: " . $e->getMessage());
    //         }
    //     }

    //     return response()->json([
    //         'status' => 'success',
    //         'message' => 'Bulk mailing completed. Some emails may have failed.',
    //     ]);
    // }


    public function savePublicationClients(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array|min:1',
        ]);

        // Logged-in admin
        $user = auth('admin')->user();
        $staff = Staff::where('user_id', $user->id)->first();

        if (!$staff) {
            return response()->json(['status' => 'error', 'message' => 'Staff details not found.']);
        }

        // ✅ Load SMTP dynamically
        $smtp = Smtpsetting::find($staff->smtpsetting_id);
        if (!$smtp) {
            return response()->json(['status' => 'error', 'message' => 'SMTP details not found.']);
        }

        Config::set('mail.mailers.dynamic', [
            'transport' => $smtp->mail_mailer,
            'host' => $smtp->mail_host,
            'port' => $smtp->mail_port,
            'encryption' => $smtp->mail_encryption,
            'username' => $smtp->mail_username,
            'password' => $smtp->mail_password,
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', 'bfcsofttech.com'),
        ]);

        Config::set('mail.from', [
            'address' => $smtp->mail_from_address,
            'name' => $smtp->mail_from_name,
        ]);

        // ✅ Load template dynamically
        $template = Templatesetting::find($staff->template_id);
        if (!$template) {
            return response()->json(['status' => 'error', 'message' => 'Template not found.']);
        }

        // Signature Mapping
        $signatureMap = [
            1 => 'components.signature-one',
            2 => 'components.signature-two',
            3 => 'components.signature-three',
            4 => 'components.signature-four',
            5 => 'components.signature-five',
        ];

        $signatureView = $signatureMap[$staff->signature_id] ?? null;
        $signatureHtml = $signatureView ? Blade::render(view($signatureView)->render()) : '';

        // Dynamic BCC List
        $bccList = collect(json_decode($smtp->mail_bcc, true))
            ->pluck('value')
            ->filter()
            ->toArray();

        // Attachment (optional)
        $attachmentPath = $template->templatemedia
            ? storage_path('app/public/' . $template->templatemedia)
            : null;

        // Get clients
        $publicationclients = PublicationClient::whereIn('id', $request->user_ids)->get();

        foreach ($publicationclients as $client) {

            $email = $client->email;

            // 🔍 Validation checks
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->storeFake($client, 'Invalid email format');
                continue;
            }

            if ($this->isDisposable($email)) {
                $this->storeFake($client, 'Disposable email domain');
                continue;
            }

            if (!$this->hasValidMX($email)) {
                $this->storeFake($client, 'Invalid email domain (no MX record)');
                continue;
            }

            if ($this->matchesFakePattern($email)) {
                $this->storeFake($client, 'Suspicious local-part in email');
                continue;
            }

            try {
                // Render template using Blade
                $templateHtml = Blade::render($template->templatedata, [
                    'name' => $client->name,
                    'signature' => $signatureHtml,
                ]);

                // Send mail using dynamic SMTP
                Mail::mailer('dynamic')->send('emails.sendmail', [
                    'templateContent' => $templateHtml,
                ], function ($message) use ($client, $bccList, $template, $attachmentPath) {

                    $message->to($client->email)
                        ->bcc($bccList)
                        ->subject($template->templatesubject ?? "We're Listening - Escalation Matrix");

                    if ($attachmentPath && file_exists($attachmentPath)) {
                        $message->attach($attachmentPath, [
                            'as' => basename($attachmentPath),
                            'mime' => mime_content_type($attachmentPath),
                        ]);
                    }
                });

                // Update client status
                $client->status = 1;
                $client->template_id = $template->id;
                $client->financialyear = Carbon::now()->format('d-m-Y');
                $client->save();
            } catch (\Exception $e) {
                $this->storeFake($client, 'SMTP Exception: ' . $e->getMessage());
                Log::error("Mail to {$email} failed: " . $e->getMessage());
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Bulk mailing completed. Some emails may have failed.',
        ]);
    }


    public function saveKlfClients(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array|min:1',
        ]);

        // Logged-in admin staff
        $user = auth('admin')->user();
        $staff = Staff::where('user_id', $user->id)->first();

        if (!$staff) {
            return response()->json(['status' => 'error', 'message' => 'Staff details not found.']);
        }

        // ✅ Load SMTP settings dynamically
        $smtp = Smtpsetting::find($staff->smtpsetting_id);
        if (!$smtp) {
            return response()->json(['status' => 'error', 'message' => 'SMTP details not found.']);
        }

        Config::set('mail.mailers.dynamic', [
            'transport' => $smtp->mail_mailer,
            'host' => $smtp->mail_host,
            'port' => $smtp->mail_port,
            'encryption' => $smtp->mail_encryption,
            'username' => $smtp->mail_username,
            'password' => $smtp->mail_password,
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', 'bfcsofttech.com'),
        ]);

        Config::set('mail.from', [
            'address' => $smtp->mail_from_address,
            'name' => $smtp->mail_from_name,
        ]);

        // ✅ Load template for KLF mail
        $template = Templatesetting::find($staff->template_id);
        if (!$template) {
            return response()->json(['status' => 'error', 'message' => 'Template not found.']);
        }

        // Signature maps
        $signatureMap = [
            1 => 'components.signature-one',
            2 => 'components.signature-two',
            3 => 'components.signature-three',
            4 => 'components.signature-four',
            5 => 'components.signature-five',
        ];

        $signatureView = $signatureMap[$staff->signature_id] ?? null;
        $signatureHtml = $signatureView ? Blade::render(view($signatureView)->render()) : '';

        // BCC dynamic list
        $bccList = collect(json_decode($smtp->mail_bcc, true))
            ->pluck('value')
            ->filter()
            ->toArray();

        // Attachment (optional)
        $attachmentPath = $template->templatemedia
            ? storage_path('app/public/' . $template->templatemedia)
            : null;

        // Fetch selected KLF clients
        $clients = KlfClient::whereIn('id', $request->user_ids)->get();

        foreach ($clients as $client) {

            $email = $client->email;

            // 🔍 Validation (same as before)
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->storeFake($client, 'Invalid email format');
                continue;
            }

            if ($this->isDisposable($email)) {
                $this->storeFake($client, 'Disposable email domain');
                continue;
            }

            if (!$this->hasValidMX($email)) {
                $this->storeFake($client, 'Invalid email domain (no MX record)');
                continue;
            }

            if ($this->matchesFakePattern($email)) {
                $this->storeFake($client, 'Suspicious local-part in email');
                continue;
            }

            try {
                // Render dynamic template
                $templateHtml = Blade::render($template->templatedata, [
                    'name' => $client->name,
                    'signature' => $signatureHtml,
                ]);

                // Send email using dynamic SMTP
                Mail::mailer('dynamic')->send('emails.sendmail', [
                    'templateContent' => $templateHtml,
                ], function ($message) use ($client, $bccList, $template, $attachmentPath) {

                    $message->to($client->email)
                        ->bcc($bccList)
                        ->subject($template->templatesubject ?? "An Invitation to the Fourth Edition of the Koshala Literature Festival");

                    // Attach file if exists
                    if ($attachmentPath && file_exists($attachmentPath)) {
                        $message->attach($attachmentPath, [
                            'as' => basename($attachmentPath),
                            'mime' => mime_content_type($attachmentPath),
                        ]);
                    }
                });

                // Update client
                $client->status = 1;
                $client->template_id = $template->id;
                $client->financialyear = Carbon::now()->format('d-m-Y');
                $client->save();
            } catch (\Exception $e) {
                $this->storeFake($client, 'SMTP Exception: ' . $e->getMessage());
                Log::error("Mail to {$email} failed: " . $e->getMessage());
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Bulk mailing completed. Some emails may have failed.',
        ]);
    }

    public function saveCapitalClients(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array|min:1',
        ]);

        $user = auth('admin')->user();
        $staff = Staff::where('user_id', $user->id)->first();

        if (!$staff) {
            return response()->json(['status' => 'error', 'message' => 'Staff details not found.']);
        }

        // ✅ 1. Load SMTP dynamically
        $smtp = Smtpsetting::find($staff->smtpsetting_id);
        if (!$smtp) {
            return response()->json(['status' => 'error', 'message' => 'SMTP details not found.']);
        }

        Config::set('mail.mailers.dynamic', [
            'transport' => $smtp->mail_mailer,
            'host' => $smtp->mail_host,
            'port' => $smtp->mail_port,
            'encryption' => $smtp->mail_encryption,
            'username' => $smtp->mail_username,
            'password' => $smtp->mail_password,
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', 'bfcsofttech.com'),
        ]);

        Config::set('mail.from', [
            'address' => $smtp->mail_from_address,
            'name' => $smtp->mail_from_name,
        ]);

        // ✅ 2. Load template dynamically
        $template = Templatesetting::find($staff->template_id);
        if (!$template) {
            return response()->json(['status' => 'error', 'message' => 'Template not found.']);
        }

        // Signature mapping
        $signatureMap = [
            1 => 'components.signature-one',
            2 => 'components.signature-two',
            3 => 'components.signature-three',
            4 => 'components.signature-four',
            5 => 'components.signature-five',
        ];

        $signatureView = $signatureMap[$staff->signature_id] ?? null;
        $signatureHtml = $signatureView ? Blade::render(view($signatureView)->render()) : '';

        // BCC dynamic list
        $bccList = collect(json_decode($smtp->mail_bcc, true))
            ->pluck('value')
            ->filter()
            ->toArray();

        // Attachment (optional)
        $attachmentPath = $template->templatemedia
            ? storage_path('app/public/' . $template->templatemedia)
            : null;

        // Fetch clients
        $capitalclients = CapitalClient::whereIn('id', $request->user_ids)->get();

        foreach ($capitalclients as $client) {

            $email = $client->email;

            // 🔍  Validation checks (same as before)
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->storeFake($client, 'Invalid email format');
                continue;
            }
            if ($this->isDisposable($email)) {
                $this->storeFake($client, 'Disposable email domain');
                continue;
            }
            if (!$this->hasValidMX($email)) {
                $this->storeFake($client, 'Invalid email domain (no MX record)');
                continue;
            }
            if ($this->matchesFakePattern($email)) {
                $this->storeFake($client, 'Suspicious local-part in email');
                continue;
            }

            try {
                // Render template dynamically
                $templateHtml = Blade::render($template->templatedata, [
                    'name' => $client->name,
                    'signature' => $signatureHtml,
                ]);

                // Send email using dynamic SMTP
                Mail::mailer('dynamic')->send('emails.sendmail', [
                    'templateContent' => $templateHtml,
                ], function ($message) use ($client, $bccList, $smtp, $attachmentPath, $template) {

                    $message->to($client->email)
                        ->bcc($bccList)
                        ->subject($template->templatesubject ?? "BFC Capital's Commitment to Integrity and Transparency");

                    if ($attachmentPath && file_exists($attachmentPath)) {
                        $message->attach($attachmentPath, [
                            'as' => basename($attachmentPath),
                            'mime' => mime_content_type($attachmentPath),
                        ]);
                    }
                });

                $client->status = 1;
                $client->template_id = $template->id;
                $client->financialyear = Carbon::now()->format('d-m-Y');
                $client->save();
            } catch (\Exception $e) {
                $this->storeFake($client, 'SMTP Exception: ' . $e->getMessage());
                Log::error("Mail to {$email} failed: " . $e->getMessage());
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Bulk mailing completed. Some emails may have failed.',
        ]);
    }


    public function saveProdigyproClients(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array|min:1',
        ]);

        // Logged in admin → get staff
        $user = auth('admin')->user();
        $staff = Staff::where('user_id', $user->id)->first();

        if (!$staff) {
            return response()->json(['status' => 'error', 'message' => 'Staff details not found.']);
        }

        // Load SMTP
        $smtp = Smtpsetting::find($staff->smtpsetting_id);
        if (!$smtp) {
            return response()->json(['status' => 'error', 'message' => 'SMTP details not found.']);
        }

        // Configure dynamic SMTP mailer
        Config::set('mail.mailers.dynamic', [
            'transport' => $smtp->mail_mailer,
            'host' => $smtp->mail_host,
            'port' => $smtp->mail_port,
            'encryption' => $smtp->mail_encryption,
            'username' => $smtp->mail_username,
            'password' => $smtp->mail_password,
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', 'bfcsofttech.com'),
        ]);

        // From email setup
        Config::set('mail.from', [
            'address' => $smtp->mail_from_address,
            'name'    => $smtp->mail_from_name,
        ]);

        // Load template
        $template = Templatesetting::find($staff->template_id);
        if (!$template) {
            return response()->json(['status' => 'error', 'message' => 'Template not found.']);
        }

        // Load signature
        $signatureMap = [
            1 => 'components.signature-one',
            2 => 'components.signature-two',
            3 => 'components.signature-three',
            4 => 'components.signature-four',
            5 => 'components.signature-five',
        ];

        $signatureView = $signatureMap[$staff->signature_id] ?? null;
        $signatureHtml = $signatureView ? Blade::render(view($signatureView)->render()) : '';

        // Fetch static clients
        $clients = ProdigyproClient::whereIn('id', $request->user_ids)->get();

        // BCC list decode
        $bccList = collect(json_decode($smtp->mail_bcc, true))
            ->pluck('value')
            ->filter()
            ->toArray();

        foreach ($clients as $client) {
            $email = $client->email;

            // 1. Validate Email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->storeFake($client, 'Invalid email format');
                continue;
            }
            if ($this->isDisposable($email)) {
                $this->storeFake($client, 'Disposable email domain');
                continue;
            }
            if (!$this->hasValidMX($email)) {
                $this->storeFake($client, 'Invalid email domain (no MX record)');
                continue;
            }
            if ($this->matchesFakePattern($email)) {
                $this->storeFake($client, 'Suspicious local-part in email');
                continue;
            }

            try {
                // Render dynamic template
                $templateHtml = Blade::render($template->templatedata, [
                    'name'      => $client->name,
                    'signature' => $signatureHtml,
                ]);

                // Attachment
                $attachmentPath = $template->templatemedia
                    ? storage_path('app/public/' . $template->templatemedia)
                    : null;

                // Send email
                Mail::mailer('dynamic')->send('emails.sendmail', [
                    'templateContent' => $templateHtml,
                ], function ($message) use ($client, $bccList, $template, $attachmentPath) {
                    $message->to($client->email)
                        ->bcc($bccList)
                        ->subject($template->templatesubject ?? "Prodigy Pro – Important Update");

                    // Attach file if exists
                    if ($attachmentPath && file_exists($attachmentPath)) {
                        $message->attach($attachmentPath, [
                            'as'   => basename($attachmentPath),
                            'mime' => mime_content_type($attachmentPath),
                        ]);
                    }
                });

                // Update client
                $client->status = 1;
                $client->template_id = $template->id;
                $client->financialyear = Carbon::now()->format('d-m-Y');
                $client->save();
            } catch (\Exception $e) {
                $this->storeFake($client, 'SMTP Exception: ' . $e->getMessage());
                Log::error("Mail to {$email} failed: " . $e->getMessage());
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Bulk Prodigy Pro mailing completed. Some emails may have failed.',
        ]);
    }

    public function saveProdigyproNewsletter(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array|min:1',
        ]);

        $user = auth('admin')->user();
        $staff = Staff::where('user_id', $user->id)->first();

        if (!$staff) {
            return response()->json(['status' => 'error', 'message' => 'Staff details not found.']);
        }

        // ✅ 1. Load SMTP settings dynamically
        $smtp = Smtpsetting::find($staff->smtpsetting_id);
        if (!$smtp) {
            return response()->json(['status' => 'error', 'message' => 'SMTP details not found.']);
        }

        Config::set('mail.mailers.dynamic', [
            'transport' => $smtp->mail_mailer,
            'host' => $smtp->mail_host,
            'port' => $smtp->mail_port,
            'encryption' => $smtp->mail_encryption,
            'username' => $smtp->mail_username,
            'password' => $smtp->mail_password,
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', 'bfcsofttech.com'), // ✅ Fix HELO issue

        ]);

        Config::set('mail.from', [
            'address' => $smtp->mail_from_address,
            'name' => $smtp->mail_from_name,
        ]);

        // ✅ 2. Load template
        $template = Templatesetting::find($staff->template_id);
        if (!$template) {
            return response()->json(['status' => 'error', 'message' => 'Template not found.']);
        }
        $signatureMap = [
            1 => 'components.signature-one',
            2 => 'components.signature-two',
            3 => 'components.signature-three',
            4 => 'components.signature-four',
            5 => 'components.signature-five',
        ];

        $signatureView = $signatureMap[$staff->signature_id] ?? null;

        $signatureHtml = $signatureView ? Blade::render(view($signatureView)->render()) : '';

        // ✅ 4. Prepare clients
        $prodigyproclients = ProdigyProNewsletter::whereIn('id', $request->user_ids)->get();

        foreach ($prodigyproclients as $client) {
            $email = $client->email;

            // Validation checks (as before)
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->storeFake($client, 'Invalid email format');
                continue;
            }
            if ($this->isDisposable($email)) {
                $this->storeFake($client, 'Disposable email domain');
                continue;
            }
            if (!$this->hasValidMX($email)) {
                $this->storeFake($client, 'Invalid email domain (no MX record)');
                continue;
            }
            if ($this->matchesFakePattern($email)) {
                $this->storeFake($client, 'Suspicious local-part in email');
                continue;
            }

            try {
                // ✅ Send mail using dynamic template directly
                $bccList = collect(json_decode($smtp->mail_bcc, true))
                    ->pluck('value')
                    ->filter()
                    ->toArray();


                $templateHtml = Blade::render($template->templatedata, [
                    'name' => $client->name,
                    'signature' => $signatureHtml,
                ]);

                $attachmentPath = $template->templatemedia
                    ? storage_path('app/public/' . $template->templatemedia)
                    : null;

                Mail::mailer('dynamic')->send('emails.sendmail', [
                    'templateContent' => $templateHtml,
                ], function ($message) use ($client, $bccList, $smtp, $template, $attachmentPath) {
                    $message->to($client->email)
                        ->bcc($bccList)
                        ->subject($template->templatesubject ?? "BFC Capital's Commitment to Integrity and Transparency");

                    // Attach dynamic newsletter if it exists
                    if ($attachmentPath && file_exists($attachmentPath)) {
                        $message->attach($attachmentPath, [
                            'as' => basename($attachmentPath),
                            'mime' => mime_content_type($attachmentPath),
                        ]);
                    }
                });
                $client->status = 1;
                $client->template_id = $template->id;
                $client->financialyear = Carbon::now()->format('d-m-Y');
                $client->save();
            } catch (\Exception $e) {
                dd($e->getMessage());
                $this->storeFake($client, 'SMTP Exception: ' . $e->getMessage());
                Log::error("Mail to {$email} failed: " . $e->getMessage());
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Bulk mailing completed. Some emails may have failed.',
        ]);
    }


    /**
     * Save user to fake_mails and mark as status 2
     */
    private function storeFake($client, $reason)
    {
        $client->status = 2;
        $client->save();

        FakeMail::create([
            'name'      => $client->name,
            'email'     => $client->email,
            'mobile'    => $client->mobile,
            'pcname'        => $client->pcname,
            'pmname'        => $client->pmname,
            'financialyear' => $client->financialyear,
            'reason'        => $reason,
        ]);
    }

    private function hasValidMX($email)
    {
        $domain = substr(strrchr($email, "@"), 1);
        return checkdnsrr($domain, 'MX');
    }

    /**
     * Check against known disposable domains
     */
    private function isDisposable($email)
    {
        $domain = strtolower(substr(strrchr($email, "@"), 1));
        return in_array($domain, $this->disposableDomains);
    }

    /**
     * Detect suspicious local-part (before @)
     */
    private function matchesFakePattern($email)
    {
        $local = explode('@', $email)[0];

        foreach ($this->fakePatterns as $pattern) {
            if (preg_match($pattern, $local)) {
                return true;
            }
        }

        return false;
    }
}
