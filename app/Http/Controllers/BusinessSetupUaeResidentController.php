<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\BusinessSetupUaeResident;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class BusinessSetupUaeResidentController extends Controller
{
    public function index()
    {
        $clientId = Auth::guard('client')->id();
        $registration = BusinessSetupUaeResident::where('client_id', $clientId)->first();

        $documents = [
            'passport_copy'          => 'Passport Copy',
            'white_background_photo' => 'White Background Photo',
            'eid'                    => 'Emirates ID',
            'visa'                   => 'Visa Copy',
            'mobile_number'          => 'Mobile Number',
            'email'                  => 'Email',
        ];
       
        $uploadedDocuments = [];
        if ($registration) {
            foreach ($documents as $key => $label) {
                if (!empty($registration->$key)) {
                    $uploadedDocuments[] = $key;
                }
            }
        }

        return view('client.businesssetup.uaeresident.index', compact('documents', 'uploadedDocuments', 'registration'));
    }

    public function create($doc)
    {
        return view('client.businesssetup.uaeresident.create', compact('doc'));
    }
    
    public function store(Request $request)
    {
        $clientId = Auth::guard('client')->id();
        $registration = BusinessSetupUaeResident::firstOrNew(['client_id' => $clientId]);
    
        $fields = [
            'passport_copy',
            'white_background_photo',
            'eid',
            'visa',
            'mobile_number',
            'email',
        ];
        
        $rules = [];
        foreach ($fields as $field) {
            $rules[$field . '_files.*'] = 'mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048'; // Max 2MB per file
        }
    
        // $request->validate($rules);
        
        $request->validate($rules, [], [
            'passport_copy.*'           => 'Passport Copy',
            'white_background_photo.*'  => 'White Background Photo',
            'eid.*'                     => 'Emirates ID',
            'visa.*'                    => 'Visa Copy',
            'mobile_number.*'           => 'Mobile Number',
            'email.*'                   => 'Email',
        ]);
        
        $hasAnyData = false;
        
        foreach ($fields as $field) {
            $text = $request->input($field);
            $files = [];
    
            if ($request->hasFile($field . '_files')) {
                foreach ($request->file($field . '_files') as $file) {
                    // Encrypt
                    // $files[] = $file->store("businesssetup_uaeresident/{$clientId}/{$field}", 'public');
                    
                    // Original File Name
                    $originalName = $file->getClientOriginalName();
                    $path = "businesssetup_uaeresident/{$clientId}/{$field}/" . $originalName;
                    $file->storeAs("businesssetup_uaeresident/{$clientId}/{$field}", $originalName, 'public');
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
    
        return redirect()->route('client.businesssetupuaeresident.index')->with('success', 'Saved successfully!');
    }


    public function edit($doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = BusinessSetupUaeResident::where('client_id', $clientId)->firstOrFail();
        return view('client.businesssetup.uaeresident.edit', compact('doc', 'registration'));
    }
    
    
    public function update(Request $request, $doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = BusinessSetupUaeResident::where('client_id', $clientId)->firstOrFail();
        
        $customLabels = [
            'passport_copy.*'           => 'Passport Copy',
            'white_background_photo.*'  => 'White Background Photo',
            'eid.*'                     => 'Emirates ID',
            'visa.*'                    => 'Visa Copy',
            'mobile_number.*'           => 'Mobile Number',
            'email.*'                   => 'Email',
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
                // $newFiles[] = $file->store("businesssetup_uaeresident/{$clientId}/{$doc}", 'public');
                
                // Original File Name
                $originalName = $file->getClientOriginalName();
                $path = "businesssetup_uaeresident/{$clientId}/{$doc}/" . $originalName;
                $file->storeAs("businesssetup_uaeresident/{$clientId}/{$doc}", $originalName, 'public');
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
    
        return redirect()->route('client.businesssetupuaeresident.index')->with('success', 'Updated successfully!');
    }

}

?>