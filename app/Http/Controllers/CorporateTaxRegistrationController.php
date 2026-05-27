<?php
/*

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\CorporateTaxRegistration;
use App\Models\CorporateTaxRegistrationDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CorporateTaxRegistrationController extends Controller
{
    // Display corporate tax registration documents
    public function index()
    {
        $clientId = Auth::guard('client')->id();

        // Get all corporate tax registrations for the client
        $corporateTaxRegistrations = CorporateTaxRegistration::where('client_id', $clientId)->get();

      
        $uploadedDocuments = [];

        foreach ($corporateTaxRegistrations as $registration) {
            // Files from document table
            $fileDocs = CorporateTaxRegistrationDocument::where('corporate_tax_registration_id', $registration->id)
                ->pluck('doc_type')
                ->toArray();
        
            $uploadedDocuments = array_merge($uploadedDocuments, $fileDocs);
        
            // Fields directly stored in corporate_tax_registrations table
            $fieldMap = [
                'bank_details'   => $registration->bank_details,
                'fta_login'      => $registration->fta_login,
                'mobile_no'      => $registration->mobile_no,
                'email'          => $registration->email,
                'office_address' => $registration->office_address,
            ];
        
            foreach ($fieldMap as $docType => $value) {
                if (!empty($value)) {
                    $uploadedDocuments[] = $docType;
                }
            }
        }



        $documents = [
            'trade_license' => 'Trade License',
            'moa' => 'MOA or AOA',
            'passport' => 'Passport Copy of Partners',
            'eid' => 'Emirates ID of Partners',
            'visa' => 'Visa Copy of Partners',
            'office_address' => 'Office Address with PO Box',
            'bank_details' => 'Bank Details (IBAN/Bank Name/Branch)',
            'fta_login' => 'FTA Login Credentials',
            'mobile_no' => 'Mobile Number',
            'email' => 'Email ID',
        ];

        return view('registration.corporatetax.index', compact('documents', 'uploadedDocuments'));
    }
    
    public function create($doc)
    {
        $availableDocs = [
            'trade_license', 'moa', 'passport', 'eid', 'visa',
            'office_address', 'bank_details', 'fta_login', 'mobile_no',
            'email',
        ];
    
        $corporateTaxRegistrations = CorporateTaxRegistration::where('client_id', Auth::guard('client')->id())->get();
    

        foreach ($corporateTaxRegistrations as $ctregistration) {
            $documents = CorporateTaxRegistrationDocument::where('corporate_tax_registration_id', $ctregistration->id)
                ->where('doc_type', $doc)
                ->get();
        }
        return view('registration.corporatetax.create', compact('doc'));
    }

    // Store corporate tax registration document
    public function store(Request $request)
    {
        $rules = [
            'trade_license_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'moa_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'passport_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'eid_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'visa_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'office_address_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'bank_details_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'fta_login_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'mobile_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'email_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
        ];
        
        $messages = [
            'trade_license_files.*.mimes' => 'The Trade License files must be of type: pdf, jpg, jpeg, or png.',
            'moa_files.*.mimes' => 'The Moa files must be of type: pdf, jpg, jpeg, or png.',
            'passport_files.*.mimes' => 'The Passport files must be of type: pdf, jpg, jpeg, or png.',
            'eid_files.*.mimes' => 'The Eid files must be of type: pdf, jpg, jpeg, or png.',
            'visa_files.*.mimes' => 'The Visa files must be of type: pdf, jpg, jpeg, or png.',
            'office_address_files.*.mimes' => 'The Office Address files must be of type: pdf, jpg, jpeg, or png.',
            'bank_details_files.*.mimes' => 'The Bank Details files must be of type: pdf, jpg, jpeg, or png.',
            'fta_login_files.*.mimes' => 'The FTA Login Credentials files must be of type: pdf, jpg, jpeg, or png.',
            'mobile_files.*.mimes' => 'The Mobile files must be of type: pdf, jpg, jpeg, or png.',
            'email_files.*.mimes' => 'The Email files must be of type: pdf, jpg, jpeg, or png.',
        ];

        // $validated = $request->validate($rules);
        
        $validated = $request->validate($rules, $messages);

        // Store new corporate tax registration
        $registration = CorporateTaxRegistration::create([
            'client_id' => Auth::guard('client')->id(),
            'bank_details' => $request->bank_details,
            'fta_login' => $request->fta_login,
            'mobile_no' => $request->mobile_no,
            'email' => $request->email,
            'office_address' => $request->office_address,
        ]);

        $docMap = [
            'trade_license_files' => 'trade_license',
            'moa_files' => 'moa',
            'passport_files' => 'passport',
            'eid_files' => 'eid',
            'visa_files' => 'visa',
            'office_address_files' => 'office_address',
            'bank_details_files' => 'bank_details',
            'fta_login_files' => 'fta_login',
            'mobile_files' => 'mobile_no',
            'email_files' => 'email',
        ];
        
        $uploadedFiles = []; // collect uploaded filenames here
        
        foreach ($docMap as $inputName => $docType) {
            if ($request->hasFile($inputName)) {
                foreach ($request->file($inputName) as $file) {
                    $path = $file->store("corporate_tax_registrations/{$registration->id}/{$docType}", 'public');

                    CorporateTaxRegistrationDocument::create([
                        'corporate_tax_registration_id' => $registration->id,
                        'doc_type' => $docType,
                        'file_path' => $path,
                    ]);
                    
                    $uploadedFiles[] = basename($path); // collect file name
                }
            }
        }

        // return redirect()->route('client.corporatetaxregistration..index')->with('success', 'Corporate Tax Registration documents uploaded successfully!');
        
        return redirect()
    ->route('client.corporatetaxregistration.index')
    ->with('success', 'Corporate Tax Registration documents uploaded successfully!')->with('uploaded_files', $uploadedFiles);

    }

    public function edit($doc)
    {
        $clientId = Auth::guard('client')->id();
    
        $corporateTaxRegistration = CorporateTaxRegistration::where('client_id', $clientId)->first();
    
        if (!$corporateTaxRegistration) {
            return redirect()->route('client.corporatetaxregistration.index')->with('error', 'No corporate tax registration found.');
        }
    
        // Get files
        $existingDocuments = CorporateTaxRegistrationDocument::where('corporate_tax_registration_id', $corporateTaxRegistration->id)
            ->where('doc_type', $doc)
            ->get();
    
        // Check if value exists in table (for data-only fields like mobile_no, email, etc.)
        $dataFieldValue = $corporateTaxRegistration->$doc ?? null;
    
        return view('registration.corporatetax.edit', compact('doc', 'existingDocuments', 'dataFieldValue'));
    }

    public function update(Request $request, $doc)
    {
        // Log::info("Update method called for document: {$doc}");
    
        $clientId = Auth::guard('client')->id();
    
        $corporateTaxRegistration = CorporateTaxRegistration::where('client_id', $clientId)->first();
        
        if ($request->filled('text_field_value')) {
            $allowedFields = ['mobile_no', 'email', 'office_address', 'bank_details', 'fta_login'];
            if (in_array($doc, $allowedFields)) {
                $corporateTaxRegistration->$doc = $request->text_field_value;
                $corporateTaxRegistration->save();
            }
        }


    
        if (!$corporateTaxRegistration) {
            return redirect()->route('client.corporatetaxregistration.index')->with('error', 'No corporate tax registration found.');
        }
    
        // Log::info("VAT Registration found for client_id: {$clientId}, ID: {$vatRegistration->id}");
    
        $existingDocuments = CorporateTaxRegistrationDocument::where('corporate_tax_registration_id', $corporateTaxRegistration->id)
            ->where('doc_type', $doc)
            ->get();
    
        // Log::info("Existing Documents: ", $existingDocuments->toArray());
    
        if ($existingDocuments->isNotEmpty() && $request->has('replace_file') && $request->replace_file == 'on') {
    
            // Log::info("Existing documents found, deleting them.");
    
            // Delete all the existing documents for the given doc_type
            foreach ($existingDocuments as $existingDocument) {
                // Delete the old file from storage
                if ($existingDocument->file_path) {
                    Storage::disk('public')->delete($existingDocument->file_path);
                }
                // Delete the old document from the database
                $existingDocument->delete();
            }
            
            $validated = $request->validate([
                "{$doc}_files.*" => 'file|mimes:pdf,jpg,jpeg,png',
            ], [
                "{$doc}_files.*.mimes" => ucfirst(str_replace('_', ' ', $doc)) . ' files must be of type: pdf, jpg, jpeg, or png.',
            ], [
                "{$doc}_files" => ucfirst(str_replace('_', ' ', $doc)) . ' files',
            ]);

            // Log::info("File validation passed for doc_type: {$doc}.");
    
            // Store all the new files
            if ($request->hasFile("{$doc}_files")) {
                foreach ($request->file("{$doc}_files") as $file) {
                    // Store each new file
                    $path = $file->store("corporate_tax_registrations/{$corporateTaxRegistration->id}/{$doc}", 'public');
    
                    // Save each new document record in the database
                    CorporateTaxRegistrationDocument::create([
                        'corporate_tax_registration_id' => $corporateTaxRegistration->id,
                        'doc_type' => $doc,
                        'file_path' => $path,
                    ]);
                    // Log::info("New file uploaded and record created for doc_type: {$doc}, file path: {$path}");
                }
            }
    
            return redirect()->route('client.corporatetaxregistration.index')->with('success', 'Documents replaced successfully!');
        } 
        
        if ($request->hasFile("{$doc}_files")) {
            
            $validated = $request->validate([
                "{$doc}_files.*" => 'file|mimes:pdf,jpg,jpeg,png',
            ], [
                "{$doc}_files.*.mimes" => ucfirst(str_replace('_', ' ', $doc)) . ' files must be of type: pdf, jpg, jpeg, or png.',
            ], [
                "{$doc}_files" => ucfirst(str_replace('_', ' ', $doc)) . ' files',
            ]);

            // Store the new file as an additional document
            foreach ($request->file("{$doc}_files") as $file) {
                $path = $file->store("corporate_tax_registrations/{$corporateTaxRegistration->id}/{$doc}", 'public');
    
                // Create a new document record for the newly uploaded file
                CorporateTaxRegistrationDocument::create([
                    'corporate_tax_registration_id' => $corporateTaxRegistration->id,
                    'doc_type' => $doc,
                    'file_path' => $path,
                ]);
            }
    
            return redirect()->route('client.corporatetaxregistration.index')->with('success', 'New document added successfully!');
        }
        // Return with error if no files uploaded
        return redirect()->route('client.corporatetaxregistration.index')->with('error', 'Please upload a valid document.');
        
        // return redirect()->route('edit', ['doc' => $doc])->withErrors($validated);

    }
}

*/

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\CorporateTaxRegistration;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CorporateTaxRegistrationController extends Controller
{
    public function index()
    {
        $clientId = Auth::guard('client')->id();

        $registration = CorporateTaxRegistration::where('client_id', $clientId)->first();

        $documents = [
            'trade_license' => 'Trade License',
            'moa' => 'MOA or AOA',
            'passport' => 'Passport Copy of Partners',
            'eid' => 'Emirates ID of Partners',
            'visa' => 'Visa Copy of Partners',
            'office_address' => 'Office Address with PO Box',
            'bank_details' => 'Bank Details',
            'fta_login' => 'FTA Login Credentials',
            'mobile_no' => 'Mobile Number',
            'email' => 'Email ID',
        ];

        $uploadedDocuments = [];
        if ($registration) {
            foreach ($documents as $key => $label) {
                if (!empty($registration->$key)) {
                    $uploadedDocuments[] = $key;
                }
            }
        }

        return view('client.registration.corporatetax.index', compact('documents', 'uploadedDocuments', 'registration'));
    }

    public function create($doc)
    {
        return view('client.registration.corporatetax.create', compact('doc'));
    }
    
    public function store(Request $request)
    {
        $clientId = Auth::guard('client')->id();
        $registration = CorporateTaxRegistration::firstOrNew(['client_id' => $clientId]);
    
        $fields = [
            'trade_license',
            'moa',
            'passport',
            'eid',
            'visa',
            'office_address',
            'bank_details',
            'fta_login',
            'mobile_no',
            'email',
        ];
        
        $rules = [];
        foreach ($fields as $field) {
            $rules[$field . '_files.*'] = 'mimes:pdf,jpg,jpeg,png|max:2048'; // Max 2MB per file
        }
    
        // $request->validate($rules);
        
        $request->validate($rules, [], [
            'trade_license_files.*' => 'Trade License Files',
            'moa_files.*'           => 'MOA Files',
            'passport_files.*'      => 'Passport Files',
            'eid_files.*'           => 'Emirates ID Files',
            'visa_files.*'          => 'Visa Files',
            'office_address_files.*'=> 'Office Address Files',
            'bank_details_files.*'  => 'Bank Details Files',
            'fta_login_files.*'     => 'FTA Login Files',
            'mobile_no_files.*'     => 'Mobile Number Files',
            'email_files.*'         => 'Email Files',
        ]);
        
        $hasAnyData = false;
        
        foreach ($fields as $field) {
            $text = $request->input($field);
            $files = [];
    
            if ($request->hasFile($field . '_files')) {
                foreach ($request->file($field . '_files') as $file) {
                    
                    // Encrpty
                    // $files[] = $file->store("corporate_tax_registrations/{$clientId}/{$field}", 'public');
                    
                    // Original File Name
                    $originalName = $file->getClientOriginalName();
                    $path = "corporate_tax_registrations/{$clientId}/{$field}/" . $originalName;
                    $file->storeAs("corporate_tax_registrations/{$clientId}/{$field}", $originalName, 'public');
                    $files[] = $path;
                }
            }
    
            if (!empty($text) || !empty($files)) {
                $hasAnyData = true;
                $registration->$field = json_encode([
                    'text' => $text,
                    'files' => $files
                ]);
            }
        }
        
        if (!$hasAnyData)
        {
            return back()->withErrors(['error' => 'Please fill in at least one field (text or file).']);
        }
    
        $registration->save();
    
        return redirect()->route('client.corporatetaxregistration.index')->with('success', 'Saved successfully!');
    }
    
    public function edit($doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = CorporateTaxRegistration::where('client_id', $clientId)->firstOrFail();
    
        return view('client.registration.corporatetax.edit', compact('doc', 'registration'));
    }

    
    public function update(Request $request, $doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = CorporateTaxRegistration::where('client_id', $clientId)->firstOrFail();
        
        $customLabels = [
            'trade_license_files.*' => 'Trade License Files',
            'moa_files.*'           => 'MOA Files',
            'passport_files.*'      => 'Passport Files',
            'eid_files.*'           => 'Emirates ID Files',
            'visa_files.*'          => 'Visa Files',
            'office_address_files.*'=> 'Office Address Files',
            'bank_details_files.*'  => 'Bank Details Files',
            'fta_login_files.*'     => 'FTA Login Files',
            'mobile_no_files.*'     => 'Mobile Number Files',
            'email_files.*'         => 'Email Files',
        ];
    
        // Validate with static label mapping
        $request->validate([
            $doc . '_files.*' => 'mimes:pdf,jpg,jpeg,png|max:2048',
        ], [], [
            $doc . '_files.*' => $customLabels[$doc . '_files.*'] ?? 'Document Files',
        ]);
    
        $existing = json_decode($registration->$doc, true) ?? ['text' => '', 'files' => []];
        $hasAnyData = false;
    
        // Update text
        if ($request->filled('text_field_value')) {
            $existing['text'] = $request->text_field_value;
            $hasAnyData = true;
        }
    
        // Update files
        if ($request->hasFile($doc . '_files')) {
            $newFiles = [];
            foreach ($request->file($doc . '_files') as $file) {
                // Encrypt
                // $newFiles[] = $file->store("corporate_tax_registrations/{$clientId}/{$doc}", 'public');
                
                // Original File Name
                $originalName = $file->getClientOriginalName();
                $path = "corporate_tax_registrations/{$clientId}/{$doc}/" . $originalName;
                $file->storeAs("corporate_tax_registrations/{$clientId}/{$doc}", $originalName, 'public');
                $newFiles[] = $path;
            }

            if ($request->has('replace_file')) {
                // Delete old files
                foreach ($existing['files'] as $oldFile) {
                    if (Storage::disk('public')->exists($oldFile)) {
                        Storage::disk('public')->delete($oldFile);
                    }
                }
                // Replace with new files
                $existing['files'] = $newFiles;
            } else {
                // Append new files to existing ones
                $existing['files'] = array_merge($existing['files'], $newFiles);
            }
            
            $hasAnyData = true;
        }
        
        if (!$hasAnyData) {
            return back()->withErrors(['error' => 'Please update text or upload at least one file.']);
        }
    
        $registration->$doc = json_encode($existing);
        $registration->save();
    
        return redirect()->route('client.corporatetaxregistration.index')->with('success', 'Updated successfully!');
    }

}
