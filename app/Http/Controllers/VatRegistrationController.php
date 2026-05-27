<?php
/*

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\VatRegistration;
use App\Models\VatRegistrationDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;


class VatRegistrationController extends Controller
{
    public function index()
    {
        
        $clientId = Auth::guard('client')->id();  // Get the logged-in client ID

        // Get all VAT registrations for the client
        $vatRegistrations = VatRegistration::where('client_id', $clientId)->get();
    
        // Initialize the array to store the document types
        $uploadedDocuments = [];
    
        // Iterate over each VAT registration record and fetch the documents
        foreach ($vatRegistrations as $vatRegistration) {
            $documents = VatRegistrationDocument::where('vat_registration_id', $vatRegistration->id)
                ->pluck('doc_type')->toArray();
    
            // Merge the documents for the current VAT registration with the overall array
            $uploadedDocuments = array_merge($uploadedDocuments, $documents);
        }
    
        // dd('Client ID:', $clientId, 'Uploaded Documents:', $uploadedDocuments);
        

        // List of document types
        $documents = [
            'trade_license' => 'Trade License',
            'moa' => 'MOA',
            'passport' => 'Passport copy of all the partners',
            'eid' => 'Emirates ID of all the partners',
            'visa' => 'Visa Copy of all the partners',
            'sales_invoice' => 'Sales Invoices over 187,500 AED',
            'bank_ac_no' => 'Bank A/c No',
            'bank_name' => 'Bank Name',
            'mobile_no' => 'Mobile No',
            'email_id' => 'Email ID',
            'iban' => 'IBAN',
            'office_address' => 'Office Address with PO box',
            'bank_address' => 'Bank Address',
        ];
    
        return view('registration.vatregistration.index', compact('documents', 'uploadedDocuments'));
        
    }

    
    public function create($doc)
    {
        $availableDocs = [
            'trade_license', 'moa', 'passport', 'eid', 'visa',
            'sales_invoice', 'bank_ac_no', 'bank_name', 'mobile_no',
            'email_id', 'iban', 'office_address', 'bank_address'
        ];
    
        $vatRegistrations = VatRegistration::where('client_id', Auth::guard('client')->id())->get();
    

        foreach ($vatRegistrations as $registration) {
            $documents = VatRegistrationDocument::where('vat_registration_id', $registration->id)
                ->where('doc_type', $doc)
                ->get();
        }
        return view('registration.vatregistration.create', compact('doc'));
    }


    // Store or update the document file
    public function store(Request $request)
    {
        // Validation rules
        $rules = [
            'trade_license_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'moa_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'passport_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'eid_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'visa_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'sales_invoice_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'bank_ac_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'bank_name_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'mobile_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'email_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'iban_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'office_address_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
            'bank_address_files.*' => 'file|mimes:pdf,jpg,jpeg,png',
        ];
        
        $messages = [
            'trade_license_files.*.mimes' => 'The Trade License files must be of type: pdf, jpg, jpeg, or png.',
            'moa_files.*.mimes' => 'The Moa files must be of type: pdf, jpg, jpeg, or png.',
            'passport_files.*.mimes' => 'The Passport files must be of type: pdf, jpg, jpeg, or png.',
            'eid_files.*.mimes' => 'The Eid files must be of type: pdf, jpg, jpeg, or png.',
            'visa_files.*.mimes' => 'The Visa files must be of type: pdf, jpg, jpeg, or png.',
            'sales_invoice_files.*.mimes' => 'The Sales Invoice files must be of type: pdf, jpg, jpeg, or png.',
            'bank_ac_files.*.mimes' => 'The Bank Account files must be of type: pdf, jpg, jpeg, or png.',
            'bank_name_files.*.mimes' => 'The Bank Name files must be of type: pdf, jpg, jpeg, or png.',
            'mobile_files.*.mimes' => 'The Mobile files must be of type: pdf, jpg, jpeg, or png.',
            'email_files.*.mimes' => 'The Email files must be of type: pdf, jpg, jpeg, or png.',
            'iban_files.*.mimes' => 'The IBAN files must be of type: pdf, jpg, jpeg, or png.',
            'office_address_files.*.mimes' => 'The Office Address files must be of type: pdf, jpg, jpeg, or png.',
            'bank_address_files.*.mimes' => 'The Bank Address files must be of type: pdf, jpg, jpeg, or png.',
        ];

        // $validated = $request->validate($rules);
        
        $validated = $request->validate($rules, $messages);


        // Create or update VAT registration record
        $registration = VatRegistration::create([
            'client_id' => Auth::guard('client')->id(),
            'bank_ac_no' => $request->bank_ac_no,
            'bank_name' => $request->bank_name,
            'mobile_no' => $request->mobile_no,
            'email' => $request->email,
            'iban' => $request->iban,
            'office_address' => $request->office_address,
            'bank_address' => $request->bank_address,
        ]);

        // Log::info('VAT Registration parent row saved with ID: ' . $registration->id);

        // Document upload and replacement logic
        $docMap = [
            'trade_license_files' => 'trade_license',
            'moa_files' => 'moa',
            'passport_files' => 'passport',
            'eid_files' => 'eid',
            'visa_files' => 'visa',
            'sales_invoice_files' => 'sales_invoice',
            'bank_ac_files' => 'bank_ac_no',
            'bank_name_files' => 'bank_name',
            'mobile_files' => 'mobile_no',
            'email_files' => 'email_id',
            'iban_files' => 'iban',
            'office_address_files' => 'office_address',
            'bank_address_files' => 'bank_address',
        ];

        foreach ($docMap as $inputName => $docType)
        {
            if ($request->hasFile($inputName)) {
                foreach ($request->file($inputName) as $file) {
                    // Store new file
                    $path = $file->store("vat_registrations/{$registration->id}/{$docType}", 'public');
    
                    // Save the new document record
                    VatRegistrationDocument::create([
                        'vat_registration_id' => $registration->id,
                        'doc_type' => $docType,
                        'file_path' => $path,
                    ]);
                }
            }
        }

        return redirect()
            ->route('client.vatregistration.index')
            ->with('success', 'VAT Registration documents uploaded successfully!');
    }
    
    public function edit($doc)
    {
        $clientId = Auth::guard('client')->id();
    
        $vatRegistration = VatRegistration::where('client_id', $clientId)->first();
    
        if (!$vatRegistration) {
            return redirect()->route('client.vatregistration.index')->with('error', 'No VAT registration found.');
        }
    
        $existingDocuments = VatRegistrationDocument::where('vat_registration_id', $vatRegistration->id)
            ->where('doc_type', $doc)
            ->get();
    
        return view('registration.vatregistration.edit', compact('doc', 'existingDocuments'));
    }

    public function update(Request $request, $doc)
    {
        // Log::info("Update method called for document: {$doc}");
    
        $clientId = Auth::guard('client')->id();
    
        $vatRegistration = VatRegistration::where('client_id', $clientId)->first();
    
        if (!$vatRegistration) {
            return redirect()->route('client.vatregistration.index')->with('error', 'No VAT registration found.');
        }
    
        // Log::info("VAT Registration found for client_id: {$clientId}, ID: {$vatRegistration->id}");
    
        $existingDocuments = VatRegistrationDocument::where('vat_registration_id', $vatRegistration->id)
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
    
            // $validated = $request->validate([
            //     "{$doc}_files.*" => 'file|mimes:pdf,jpg,jpeg,png', // Ensure file types are pdf, jpg, jpeg, or png
            // ]);
            
            $validated = $request->validate([
                "{$doc}_files.*" => 'file|mimes:pdf,jpg,jpeg,png', // Validation rule
            ], [
                // Customizing the validation message for the file input field
                "{$doc}_files.*.mimes" => ucfirst(str_replace('_', ' ', $doc)) . ' files must be of type: pdf, jpg, jpeg, or png.',
            ], [
                // Modify the attribute name to replace underscores with spaces for a cleaner message
                "{$doc}_files" => ucfirst(str_replace('_', ' ', $doc)) . ' files',
            ]);

            // Log::info("File validation passed for doc_type: {$doc}.");
    
            // Store all the new files
            if ($request->hasFile("{$doc}_files")) {
                foreach ($request->file("{$doc}_files") as $file) {
                    // Store each new file
                    $path = $file->store("vat_registrations/{$vatRegistration->id}/{$doc}", 'public');
    
                    // Save each new document record in the database
                    VatRegistrationDocument::create([
                        'vat_registration_id' => $vatRegistration->id,
                        'doc_type' => $doc,
                        'file_path' => $path,
                    ]);
                    // Log::info("New file uploaded and record created for doc_type: {$doc}, file path: {$path}");
                }
            }
    
            return redirect()->route('client.vatregistration.index')->with('success', 'Documents replaced successfully!');
        } 
        
        if ($request->hasFile("{$doc}_files")) {
            
            // $validated = $request->validate([
            //     "{$doc}_files.*" => 'file|mimes:pdf,jpg,jpeg,png', // Ensure file types are pdf, jpg, jpeg, or png
            // ]);
            
            $validated = $request->validate([
                "{$doc}_files.*" => 'file|mimes:pdf,jpg,jpeg,png', // Validation rule
            ], [
                // Customizing the validation message for the file input field
                "{$doc}_files.*.mimes" => ucfirst(str_replace('_', ' ', $doc)) . ' files must be of type: pdf, jpg, jpeg, or png.',
            ], [
                // Modify the attribute name to replace underscores with spaces for a cleaner message
                "{$doc}_files" => ucfirst(str_replace('_', ' ', $doc)) . ' files',
            ]);

            // Store the new file as an additional document
            foreach ($request->file("{$doc}_files") as $file) {
                $path = $file->store("vat_registrations/{$vatRegistration->id}/{$doc}", 'public');
    
                // Create a new document record for the newly uploaded file
                VatRegistrationDocument::create([
                    'vat_registration_id' => $vatRegistration->id,
                    'doc_type' => $doc,
                    'file_path' => $path,
                ]);
            }
    
            return redirect()->route('client.vatregistration.index')->with('success', 'New document added successfully!');
        }
        // Return with error if no files uploaded
        return redirect()->route('client.vatregistration.index')->with('error', 'Please upload a valid document.');
        
        // return redirect()->route('edit', ['doc' => $doc])->withErrors($validated);

    }
}

*/



namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\VatRegistration;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;



class VatRegistrationController extends Controller
{
    public function index()
    {
        $clientId = Auth::guard('client')->id();

        $registration = VatRegistration::where('client_id', $clientId)->first();
        
        $documents = [
            'trade_license'     => 'Trade License',
            'moa'               => 'MOA',
            'passport'          => 'Passport Copy of Partners',
            'eid'               => 'Emirates ID of Partners',
            'visa'              => 'Visa Copy of Partners',
            'sales_invoice'     => 'Sales Invoice',
            'bank_ac'           => 'Bank Accounts Details',
            'bank_name'         => 'Bank Name',
            'mobile_no'         => 'Mobile Number',
            'email'             => 'Email',
            'iban'              => 'iban',
            'office_address'    => 'Office Address',
            'bank_address'      => 'Bank Address',
        ];

        $uploadedDocuments = [];
        if ($registration) {
            foreach ($documents as $key => $label) {
                if (!empty($registration->$key)) {
                    $uploadedDocuments[] = $key;
                }
            }
        }

        return view('client.registration.vatregistration.index', compact('documents', 'uploadedDocuments', 'registration'));
    }

    public function create($doc)
    {
        return view('client.registration.vatregistration.create', compact('doc'));
    }
    
    public function store(Request $request)
    {
        $clientId = Auth::guard('client')->id();
        $registration = VatRegistration::firstOrNew(['client_id' => $clientId]);
    
        $fields = [
            'trade_license',
            'moa',
            'passport',
            'eid',
            'visa',
            'sales_invoice',
            'bank_ac',
            'bank_name',
            'mobile_no',
            'email',
            'iban',
            'office_address',
            'bank_address',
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
            'sales_invoice_files.*' => 'Sales Invoice Files',
            'bank_ac_files.*'       => 'Bank Accounts Files',
            'bank_name_files.*'     => 'Bank Name Files',
            'mobile_no_files.*'     => 'Mobile Number Files',
            'email_files.*'         => 'Email Files',
            'iban_files.*'          => 'iban Files',
            'office_address_files.*' => 'Office Address Files',
            'bank_address_files.*'  => 'Bank Address Files',
        ]);
        
        $hasAnyData = false;
    
        foreach ($fields as $field) {
            $text = $request->input($field);
            $files = [];
    
            if ($request->hasFile($field . '_files')) {
                foreach ($request->file($field . '_files') as $file) {
                    
                    // Encrypt
                    // $files[] = $file->store("vat_registrations/{$clientId}/{$field}", 'public');
                    
                    // Original File Name
                    $originalName = $file->getClientOriginalName();
                    $path = "vat_registrations/{$clientId}/{$field}/" . $originalName;
                    $file->storeAs("vat_registrations/{$clientId}/{$field}", $originalName, 'public');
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
    
        return redirect()->route('client.vatregistration.index')->with('success', 'Saved successfully!');
    }
    
    public function edit($doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = VatRegistration::where('client_id', $clientId)->firstOrFail();
    
        return view('client.registration.vatregistration.edit', compact('doc', 'registration'));
    }

    
    public function update(Request $request, $doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = VatRegistration::where('client_id', $clientId)->firstOrFail();
        
        $customLabels = [
            'trade_license_files.*' => 'Trade License Files',
            'moa_files.*'           => 'MOA Files',
            'passport_files.*'      => 'Passport Files',
            'eid_files.*'           => 'Emirates ID Files',
            'visa_files.*'          => 'Visa Files',
            'sales_invoice_files.*' => 'Sales Invoice Files',
            'bank_ac_files.*'       => 'Bank Accounts Files',
            'bank_name_files.*'     => 'Bank Name Files',
            'mobile_no_files.*'     => 'Mobile Number Files',
            'email_files.*'         => 'Email Files',
            'iban_files.*'          => 'iban Files',
            'office_address_files.*' => 'Office Address Files',
            'bank_address_files.*'  => 'Bank Address Files',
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
                // $newFiles[] = $file->store("vat_registrations/{$clientId}/{$doc}", 'public');
                
                // Original File Name
                $originalName = $file->getClientOriginalName();
                $path = "vat_registrations/{$clientId}/{$doc}/" . $originalName;
                $file->storeAs("vat_registrations/{$clientId}/{$doc}", $originalName, 'public');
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
    
        return redirect()->route('client.vatregistration.index')->with('success', 'Updated successfully!');
    }

}

?>