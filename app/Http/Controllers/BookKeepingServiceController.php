<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\BookKeepingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class BookKeepingServiceController extends Controller
{
     public function index()
    {
        // return "pp";
        $clientId = Auth::guard('client')->id();
        $registration = BookKeepingService::where('client_id', $clientId)->first();

        $documents = [
            'trade_license'                     => 'Trade License',
            'moa'                               => 'MOA',
            'aoa'                               => 'AOA',   
            'eid'                               => 'EID',
            'upfront_payment'                   => 'Upfront Payment',
            'login_credentials'                 => 'Login Credential',
            'bank_ac_number'                    => 'Bank AC Number',
            'sales_purchases'                   => 'Sales Puchases & Expenses',
            'salary_labour'                     => 'Salary Labour',
            'rent_ejari'                        => 'Rent Ejari',
            'login_creadentials'                => 'Login Creadentials',
            
        ];
       
        $uploadedDocuments = [];
        if ($registration) {
            foreach ($documents as $key => $label) {
                if (!empty($registration->$key)) {
                    $uploadedDocuments[] = $key;
                }
            }
        }

        return view('client.bookkeeping.services.index', compact('documents', 'uploadedDocuments', 'registration'));
    }

    public function create($doc)
    {
        // return $doc;
        return view('client.bookkeeping.services.create', compact('doc'));
    }

    public function store(Request $request)
    {
        $clientId = Auth::guard('client')->id();
        $registration = BookKeepingService::firstOrNew(['client_id' => $clientId]);
    
        $fields = [
            'client_id',
            'trade_license',
            'moa',
            'aoa',   
            'eid',
            'upfront_payment',
            'login_credentials',
            'bank_ac_number',
            'sales_purchases',
            'salary_labour',
            'rent_ejari',
            'login_creadentials'

        ];
        
        $rules = [];
        foreach ($fields as $field) {
            $rules[$field . '_files.*'] = 'mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048'; // Max 2MB per file
        }
    
        // $request->validate($rules);
        
        $request->validate($rules, [], [
            'trade_license'                     => 'Trade License',
            'moa'                               => 'MOA',
            'aoa'                               => 'AOA',   
            'eid'                               => 'EID',
            'upfront_payment'                   => 'Upfront Payment',
            'login_credentials'                 => 'Login Credential',
            'bank_ac_number'                    => 'Bank AC Number',
            'sales_purchases'                   => 'Sales Puchases & Expenses',
            'salary_labour'                     => 'Salary Labour',
            'rent_ejari'                        => 'Rent Ejari',
            'login_creadentials'                => 'Login Creadentials',
        ]);
        
        $hasAnyData = false;
        
        foreach ($fields as $field) {
            $text = $request->input($field);
            $files = [];
    
            if ($request->hasFile($field . '_files')) {
                foreach ($request->file($field . '_files') as $file) {
                    $files[] = $file->store("bookkeeping_service/{$clientId}/{$field}", 'public');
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
    
        return redirect()->route('client.bookkeepingservices.index')->with('success', 'Saved successfully!');
    }

    public function edit($doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = BookKeepingService::where('client_id', $clientId)->firstOrFail();
        return view('client.bookkeeping.services.edit', compact('doc', 'registration'));
    }

    public function update(Request $request, $doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = BookKeepingService::where('client_id', $clientId)->firstOrFail();
        
        $customLabels = [
             'trade_license'                    => 'Trade License',
            'moa'                               => 'MOA',
            'aoa'                               => 'AOA',   
            'eid'                               => 'EID',
            'upfront_payment'                   => 'Upfront Payment',
            'login_credentials'                 => 'Login Credential',
            'bank_ac_number'                    => 'Bank AC Number',
            'sales_purchases'                   => 'Sales Puchases & Expenses',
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
                $newFiles[] = $file->store("bookkeeping_service/{$clientId}/{$doc}", 'public');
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
    
        return redirect()->route('client.bookkeepingservices.index')->with('success', 'Updated successfully!');
    }
}
