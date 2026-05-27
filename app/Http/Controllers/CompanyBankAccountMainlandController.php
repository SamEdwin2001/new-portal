<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\CompanyBankAccountMainland;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CompanyBankAccountMainlandController extends Controller
{
    public function index()
    {
        $clientId = Auth::guard('client')->id();
        $registration = CompanyBankAccountMainland::where('client_id', $clientId)->first();

        $documents = [
            'trade_license_copy'           => 'Trade License Copy',
            'moa'                          => 'MOA',
            'passport'                     => 'Passport Copy',
            'visa'                         => 'Visa Copy',
            'eid'                          => 'Emirates ID',
            'ejari_copy'                   => 'Ejari Copy',
            'personal_bank_statement'      => 'Personal Bank Statement',
            'email'                        => 'Email',
            'uae_registered_mobile_number' => 'UAE Registered Mobile Number',
        ];

        $uploadedDocuments = [];
        if ($registration) {
            foreach ($documents as $key => $label) {
                if (!empty($registration->$key)) {
                    $uploadedDocuments[] = $key;
                }
            }
        }

        return view('client.businesssetup.companybankaccountmainland.index', compact('documents', 'uploadedDocuments', 'registration'));
    }

    public function create($doc)
    {
        return view('client.businesssetup.companybankaccountmainland.create', compact('doc'));
    }
    
    public function store(Request $request)
    {
        $clientId = Auth::guard('client')->id();
        $registration = CompanyBankAccountMainland::firstOrNew(['client_id' => $clientId]);
    
        $fields = [
            'trade_license_copy',
            'moa',
            'passport',
            'visa',
            'eid',
            'ejari_copy',
            'personal_bank_statement',
            'email',
            'uae_registered_mobile_number',
        ];
        
        $rules = [];
        foreach ($fields as $field) {
            $rules[$field . '_files.*'] = 'mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048'; // Max 2MB per file
        }
    
        // $request->validate($rules);
        
        $request->validate($rules, [], [
            'trade_license_copy.*'           => 'Trade License Copy',
            'moa.*'                          => 'MOA',
            'passport.*'                     => 'Passport Copy',
            'visa.*'                         => 'Visa Copy',
            'eid.*'                          => 'Emirates ID',
            'ejari_copy.*'                   => 'Ejari Copy',
            'personal_bank_statement.*'      => 'Personal Bank Statement',
            'email.*'                        => 'Email',
            'uae_registered_mobile_number.*' => 'UAE Registered Mobile Number',
        ]);

        $hasAnyData = false;
        
        foreach ($fields as $field) {
            $text = $request->input($field);
            $files = [];
    
            if ($request->hasFile($field . '_files')) {
                foreach ($request->file($field . '_files') as $file) {
                    // Encrypt
                    // $files[] = $file->store("company_bankaccount_mainland/{$clientId}/{$field}", 'public');
                    
                    // Original File Name
                    $originalName = $file->getClientOriginalName();
                    $path = "company_bankaccount_mainland/{$clientId}/{$field}/" . $originalName;
                    $file->storeAs("company_bankaccount_mainland/{$clientId}/{$field}", $originalName, 'public');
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
    
        return redirect()->route('client.companybankaccountmainland.index')->with('success', 'Saved successfully!');
    }


    public function edit($doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = CompanyBankAccountMainland::where('client_id', $clientId)->firstOrFail();
        return view('client.businesssetup.companybankaccountmainland.edit', compact('doc', 'registration'));
    }
    
    
    public function update(Request $request, $doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = CompanyBankAccountMainland::where('client_id', $clientId)->firstOrFail();
        
        $customLabels = [
            'trade_license_copy.*'           => 'Trade License Copy',
            'moa.*'                          => 'MOA',
            'passport.*'                     => 'Passport Copy',
            'visa.*'                         => 'Visa Copy',
            'eid.*'                          => 'Emirates ID',
            'ejari_copy.*'                   => 'Ejari Copy',
            'personal_bank_statement.*'      => 'Personal Bank Statement',
            'email.*'                        => 'Email',
            'uae_registered_mobile_number.*' => 'UAE Registered Mobile Number',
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
                // $newFiles[] = $file->store("company_bankaccount_mainland/{$clientId}/{$doc}", 'public');
                
                // Original File Name
                $originalName = $file->getClientOriginalName();
                $path = "company_bankaccount_mainland/{$clientId}/{$doc}/" . $originalName;
                $file->storeAs("company_bankaccount_mainland/{$clientId}/{$doc}", $originalName, 'public');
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
    
        return redirect()->route('client.companybankaccountmainland.index')->with('success', 'Updated successfully!');
    }

}

?>