<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\CustomRegistration;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CustomRegistrationController extends Controller
{
    public function index()
    {
        $clientId = Auth::guard('client')->id();
        $registration = CustomRegistration::where('client_id', $clientId)->first();

        $documents = [
            'trade_license' => 'Trade License',
            'moa' => 'MOA',
            'passport' => 'Passport Copy',
            'eid' => 'Emirates ID',
            'visa' => 'Visa Copy',
            'mobile_no' => 'Mobile Number',
            'email' => 'Email ID',
            'office_address' => 'Office Address with PO Box',
        ];

        $uploadedDocuments = [];
        if ($registration) {
            foreach ($documents as $key => $label) {
                if (!empty($registration->$key)) {
                    $uploadedDocuments[] = $key;
                }
            }
        }

        return view('client.registration.custom.index', compact('documents', 'uploadedDocuments', 'registration'));
    }

    public function create($doc)
    {
        return view('client.registration.custom.create', compact('doc'));
    }
    
    /*
    public function store(Request $request)
    {
        $clientId = Auth::guard('client')->id();
        $registration = CustomRegistration::firstOrNew(['client_id' => $clientId]);

        $fields = [
            'trade_license',
            'moa',
            'passport',
            'eid',
            'visa',
            'mobile_no',
            'email',
            'office_address',
        ];

        foreach ($fields as $field) {
            $text = $request->input($field);
            $files = [];

            if ($request->hasFile($field . '_files')) {
                foreach ($request->file($field . '_files') as $file) {
                    $files[] = $file->store("custom_registrations/{$clientId}/{$field}", 'public');
                }
            }

            if (!empty($text) || !empty($files)) {
                $registration->$field = json_encode(['text' => $text, 'files' => $files]);
            }
        }

        $registration->save();

        return redirect()->route('client.customregistration.index')->with('success', 'Saved successfully!');
    }
    */
    
    public function store(Request $request)
    {
        $clientId = Auth::guard('client')->id();
        $registration = CustomRegistration::firstOrNew(['client_id' => $clientId]);
    
        $fields = [
            'trade_license',
            'moa',
            'passport',
            'eid',
            'visa',
            'mobile_no',
            'email',
            'office_address',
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
            'office_address_files.*'=> 'Office Address Files',
        ]);
        
        $hasAnyData = false;
        
        foreach ($fields as $field) {
            $text = $request->input($field);
            $files = [];
    
            if ($request->hasFile($field . '_files')) {
                foreach ($request->file($field . '_files') as $file) {
                    // Encrypt
                    // $files[] = $file->store("custom_registrations/{$clientId}/{$field}", 'public');
                    
                    // Original File Name
                    $originalName = $file->getClientOriginalName();
                    $path = "custom_registrations/{$clientId}/{$field}/" . $originalName;
                    $file->storeAs("custom_registrations/{$clientId}/{$field}", $originalName, 'public');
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
    
        return redirect()->route('client.customregistration.index')->with('success', 'Saved successfully!');
    }


    public function edit($doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = CustomRegistration::where('client_id', $clientId)->firstOrFail();
        return view('client.registration.custom.edit', compact('doc', 'registration'));
    }
    
    /*
    public function update(Request $request, $doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = CustomRegistration::where('client_id', $clientId)->firstOrFail();

        $existing = json_decode($registration->$doc, true) ?? ['text' => '', 'files' => []];

        if ($request->filled('text_field_value')) {
            $existing['text'] = $request->text_field_value;
        }

        if ($request->hasFile($doc . '_files')) {
            $newFiles = [];
            foreach ($request->file($doc . '_files') as $file) {
                $newFiles[] = $file->store("custom_registrations/{$clientId}/{$doc}", 'public');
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
        }

        $registration->$doc = json_encode($existing);
        $registration->save();

        return redirect()->route('client.customregistration.index')->with('success', 'Updated successfully!');
    }
    */
    
    public function update(Request $request, $doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = CustomRegistration::where('client_id', $clientId)->firstOrFail();
        
        $customLabels = [
            'trade_license_files.*'   => 'Trade License Files',
            'moa_files.*'             => 'MOA Files',
            'passport_files.*'        => 'Passport Files',
            'eid_files.*'             => 'Emirates ID Files',
            'visa_files.*'            => 'Visa Files',
            'mobile_no_files.*'       => 'Mobile Number Files',
            'email_files.*'           => 'Email Files',
            'office_address_files.*'  => 'Office Address Files',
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
                // $newFiles[] = $file->store("custom_registrations/{$clientId}/{$doc}", 'public');
                
                // Original File Name
                $originalName = $file->getClientOriginalName();
                $path = "custom_registrations/{$clientId}/{$doc}/" . $originalName;
                $file->storeAs("custom_registrations/{$clientId}/{$doc}", $originalName, 'public');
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
    
        return redirect()->route('client.customregistration.index')->with('success', 'Updated successfully!');
    }

}

?>