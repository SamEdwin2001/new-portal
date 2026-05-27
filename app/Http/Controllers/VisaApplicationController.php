<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\VisaApplication;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class VisaApplicationController extends Controller
{
    public function index()
    {
        $clientId = Auth::guard('client')->id();
        $registration = VisaApplication::where('client_id', $clientId)->first();

        $documents = [
            'trade_license_copy'      => 'Trade License Copy',
            'visa_type'               => 'Visa Copy',
            'passport_copy'           => 'Passport Copy',
            'white_background_photo'  => 'White Background Photo',
            'offer_letter'            => 'Offer Letter',
            'visa_cancellation_copy'  => 'Visa Cancellation Copy',
        ];

        $uploadedDocuments = [];
        if ($registration) {
            foreach ($documents as $key => $label) {
                if (!empty($registration->$key)) {
                    $uploadedDocuments[] = $key;
                }
            }
        }

        return view('client.businesssetup.visaapplication.index', compact('documents', 'uploadedDocuments', 'registration'));
    }

    public function create($doc)
    {
        return view('client.businesssetup.visaapplication.create', compact('doc'));
    }
    
    public function store(Request $request)
    {
        $clientId = Auth::guard('client')->id();
        $registration = VisaApplication::firstOrNew(['client_id' => $clientId]);
    
        $fields = [
            'trade_license_copy',
            'visa_type',
            'passport_copy',
            'white_background_photo',
            'offer_letter',
            'visa_cancellation_copy',
        ];
       
        $rules = [];
        foreach ($fields as $field) {
            $rules[$field . '_files.*'] = 'mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048'; // Max 2MB per file
        }
    
        // $request->validate($rules);
        
        $request->validate($rules, [], [
            'trade_license_copy.*'      => 'Trade License Copy',
            'visa_type.*'               => 'Visa',
            'passport_copy.*'           => 'Passport Copy',
            'white_background_photo.*'  => 'White Background Photo',
            'offer_letter.*'            => 'Offer Letter',
            'visa_cancellation_copy.*'  => 'Visa Cancellation Copy',
        ]);

        $hasAnyData = false;
        
        foreach ($fields as $field) {
            $text = $request->input($field);
            $files = [];
    
            if ($request->hasFile($field . '_files')) {
                foreach ($request->file($field . '_files') as $file) {
                    // Encrypt
                    // $files[] = $file->store("visa_application/{$clientId}/{$field}", 'public');
                    
                    // Original File Name
                    $originalName = $file->getClientOriginalName();
                    $path = "visa_application/{$clientId}/{$field}/" . $originalName;
                    $file->storeAs("visa_application/{$clientId}/{$field}", $originalName, 'public');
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
    
        return redirect()->route('client.visaapplication.index')->with('success', 'Saved successfully!');
    }


    public function edit($doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = VisaApplication::where('client_id', $clientId)->firstOrFail();
        return view('client.businesssetup.visaapplication.edit', compact('doc', 'registration'));
    }
    
    
    public function update(Request $request, $doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = VisaApplication::where('client_id', $clientId)->firstOrFail();
        
        $customLabels = [
            'trade_license_copy.*'      => 'Trade License Copy',
            'visa_type.*'               => 'Visa',
            'passport_copy.*'           => 'Passport Copy',
            'white_background_photo.*'  => 'White Background Photo',
            'offer_letter.*'            => 'Offer Letter',
            'visa_cancellation_copy.*'  => 'Visa Cancellation Copy',
        ];
        
        // Validate with static label mapping
        $request->validate([
            $doc . '_files.*' => 'mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048', // Max 2MB per file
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
                // $newFiles[] = $file->store("visa_application/{$clientId}/{$doc}", 'public');
                
                // Original File Name
                $originalName = $file->getClientOriginalName();
                $path = "visa_application/{$clientId}/{$doc}/" . $originalName;
                $file->storeAs("visa_application/{$clientId}/{$doc}", $originalName, 'public');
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
    
        return redirect()->route('client.visaapplication.index')->with('success', 'Updated successfully!');
    }

}

?>