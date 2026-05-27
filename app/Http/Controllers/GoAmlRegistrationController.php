<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\GoAmlRegistration;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class GoAmlRegistrationController extends Controller
{
    public function index()
    {
        $clientId = Auth::guard('client')->id();
        $registration = GoAmlRegistration::where('client_id', $clientId)->first();

        $documents = [
            'trade_license' => 'Trade License',
            'moa' => 'MOA',
            'passport' => 'Passport Copy',
            'eid' => 'Emirates ID',
            'visa' => 'Visa Copy',
            'mobile_no' => 'Mobile Number',
            'email' => 'Email ID',
            'representative_doc' => 'Any one passport copy and Emirates ID of a Representative of company or any third party',
            'bic' => 'Bank Details',
        ];
       
       
        $uploadedDocuments = [];
        if ($registration) {
            foreach ($documents as $key => $label) {
                if (!empty($registration->$key)) {
                    $uploadedDocuments[] = $key;
                }
            }
        }

        return view('client.registration.goaml.index', compact('documents', 'uploadedDocuments', 'registration'));
    }

    public function create($doc)
    {
        return view('client.registration.goaml.create', compact('doc'));
    }
    
    public function store(Request $request)
    {
        $clientId = Auth::guard('client')->id();
        $registration = GoAmlRegistration::firstOrNew(['client_id' => $clientId]);
    
        $fields = [
            'trade_license',
            'moa',
            'passport',
            'eid',
            'visa',
            'mobile_no',
            'email',
            'representative_doc',
            'bic',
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
            'mobile_no_files.*'     => 'Mobile Number Files',
            'email_files.*'         => 'Email Files',
            'representative_doc_files.*'=> 'Any one passport copy and Emirates ID of a Representative of company or any third party Files',
            'bic_files.*'           => 'Bank Details',
        ]);
        
        $hasAnyData = false;
        
        foreach ($fields as $field) {
            $text = $request->input($field);
            $files = [];
    
            if ($request->hasFile($field . '_files')) {
                foreach ($request->file($field . '_files') as $file) {
                    // Encrypt
                    // $files[] = $file->store("goaml_registrations/{$clientId}/{$field}", 'public');
                    
                    // Original File Name
                    $originalName = $file->getClientOriginalName();
                    $path = "goaml_registrations/{$clientId}/{$field}/" . $originalName;
                    $file->storeAs("goaml_registrations/{$clientId}/{$field}", $originalName, 'public');
                    $files[] = $path;
                }
            }
    
            if (!empty($text) || !empty($files)) {
                $hasAnyData = true;
                $registration->$field = json_encode(['text' => $text, 'files' => $files]);
            }
        }
        
        if (!$hasAnyData)
        {
            return back()->withErrors(['error' => 'Please fill in at least one field (text or file).']);
        }
    
        $registration->save();
    
        return redirect()->route('client.goamlregistration.index')->with('success', 'Saved successfully!');
    }


    public function edit($doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = GoAmlRegistration::where('client_id', $clientId)->firstOrFail();
        return view('client.registration.goaml.edit', compact('doc', 'registration'));
    }
    
    
    public function update(Request $request, $doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = GoAmlRegistration::where('client_id', $clientId)->firstOrFail();
        
        $customLabels = [
            'trade_license_files.*'  => 'Trade License Files',
            'moa_files.*'            => 'MOA Files',
            'passport_files.*'       => 'Passport Files',
            'eid_files.*'            => 'Emirates ID Files',
            'visa_files.*'           => 'Visa Files',
            'mobile_no_files.*'      => 'Mobile Number Files',
            'email_files.*'          => 'Email Files',
            'representative_doc_files.*'=> 'Any one passport copy and Emirates ID of a Representative of company or any third party Files',
            'bic_files.*'            => 'Bank Details',
        ];
    
        // Validate with static label mapping
        $request->validate([
            $doc . '_files.*' => 'mimes:pdf,jpg,jpeg,png|max:2048',
        ], [], [
            $doc . '_files.*' => $customLabels[$doc . '_files.*'] ?? 'Document Files',
        ]);
    
        $existing = json_decode($registration->$doc, true) ?? ['text' => '', 'files' => []];
        $hasAnyData = false;
    
        if ($request->filled('text_field_value')) {
            $existing['text'] = $request->text_field_value;
            $hasAnyData = true;
        }
    
        if ($request->hasFile($doc . '_files')) {
            $newFiles = [];
            foreach ($request->file($doc . '_files') as $file) {
                // Encrypt
                // $newFiles[] = $file->store("goaml_registrations/{$clientId}/{$doc}", 'public');
                
                // Original File Name
                $originalName = $file->getClientOriginalName();
                $path = "goaml_registrations/{$clientId}/{$doc}/" . $originalName;
                $file->storeAs("goaml_registrations/{$clientId}/{$doc}", $originalName, 'public');
                $newFiles[] = $path;
            }
    
            if ($request->has('replace_file')) {
                foreach ($existing['files'] as $oldFile) {
                    if (Storage::disk('public')->exists($oldFile)) {
                        Storage::disk('public')->delete($oldFile);
                    }
                }
                $existing['files'] = $newFiles;
            } else {
                $existing['files'] = array_merge($existing['files'], $newFiles);
            }
            
            $hasAnyData = true;
        }
        
        if (!$hasAnyData) {
            return back()->withErrors(['error' => 'Please update text or upload at least one file.']);
        }
    
        $registration->$doc = json_encode($existing);
        $registration->save();
    
        return redirect()->route('client.goamlregistration.index')->with('success', 'Updated successfully!');
    }

}

?>