<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\VatReturnFiling;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class VatReturnFilingController extends Controller
{
    public function index()
    {
        $clientId = Auth::guard('client')->id();
        $registration = VatReturnFiling::where('client_id', $clientId)->first();

        $documents = [
            'vat_trn_certificate' => 'VAT TRN Certificate',
            'sales_invoices' => 'Sales invoices',
            'purchase_invoices' => 'Purchase invoices',
            'bank_statement' => 'Bank Statement',
            'import_invoices' => 'Import invoices',
            'fta_credentials' => 'FTA Credentials/UAE Pass',
            'accounting_software' => 'Accounting Software (Supporting documents)',
            'credit_debit_notes' => 'Credit note and Debit Note (If applicable)',
        ];
       
       
        $uploadedDocuments = [];
        if ($registration) {
            foreach ($documents as $key => $label) {
                if (!empty($registration->$key)) {
                    $uploadedDocuments[] = $key;
                }
            }
        }

        return view('client.vatfiling.vatreturnfiling.index', compact('documents', 'uploadedDocuments', 'registration'));
    }

    public function create($doc)
    {
        return view('client.vatfiling.vatreturnfiling.create', compact('doc'));
    }
    
    public function store(Request $request)
    {
        $clientId = Auth::guard('client')->id();
        $registration = VatReturnFiling::firstOrNew(['client_id' => $clientId]);
    
        $fields = [
            'vat_trn_certificate',
            'sales_invoices',
            'purchase_invoices',
            'bank_statement',
            'import_invoices',
            'fta_credentials',
            'accounting_software',
            'credit_debit_notes',
        ];
    
        $rules = [];
        foreach ($fields as $field) {
            $rules[$field . '_files.*'] = 'mimes:pdf,jpg,jpeg,png,xls,xlsx,csv|max:2048'; // Max 2MB per file
        }
    
        // $request->validate($rules);
        
        $request->validate($rules, [], [
            'vat_trn_certificate.*' => 'VAT TRN Certificate',
            'sales_invoices.*'      => 'Sales invoices',
            'purchase_invoices.*'   => 'Purchase invoices',
            'bank_statement.*'      => 'Bank Statement',
            'import_invoices.*'     => 'Import invoices',
            'fta_credentials.*'     => 'FTA Credentials/UAE Pass',
            'accounting_software.*' => 'Accounting Software (Supporting documents)',
            'credit_debit_notes.*'  => 'Credit note and Debit Note (If applicable)',
        ]);
        
        $hasAnyData = false;
        
        foreach ($fields as $field) {
            $text = $request->input($field);
            $files = [];
    
            if ($request->hasFile($field . '_files')) {
                foreach ($request->file($field . '_files') as $file) {
                    // Encrypt
                    // $files[] = $file->store("vatreturn_filing/{$clientId}/{$field}", 'public');
                    
                    // Original File Name
                    $originalName = $file->getClientOriginalName();
                    $path = "vatreturn_filing/{$clientId}/{$field}/" . $originalName;
                    $file->storeAs("vatreturn_filing/{$clientId}/{$field}", $originalName, 'public');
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
    
        return redirect()->route('client.vatreturnfiling.index')->with('success', 'Saved successfully!');
    }


    public function edit($doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = VatReturnFiling::where('client_id', $clientId)->firstOrFail();
        return view('client.vatfiling.vatreturnfiling.edit', compact('doc', 'registration'));
    }
    
    
    public function update(Request $request, $doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = VatReturnFiling::where('client_id', $clientId)->firstOrFail();
        
        $customLabels = [
            'vat_trn_certificate.*' => 'VAT TRN Certificate',
            'sales_invoices.*'      => 'Sales invoices',
            'purchase_invoices.*'   => 'Purchase invoices',
            'bank_statement.*'      => 'Bank Statement',
            'import_invoices.*'     => 'Import invoices',
            'fta_credentials.*'     => 'FTA Credentials/UAE Pass',
            'accounting_software.*' => 'Accounting Software (Supporting documents)',
            'credit_debit_notes.*'  => 'Credit note and Debit Note (If applicable)',
        ];
    
        // Validate with static label mapping
        $request->validate([
            $doc . '_files.*' => 'mimes:pdf,jpg,jpeg,png,xls,xlsx,csv|max:2048', // Max 2MB per file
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
                // $newFiles[] = $file->store("vatreturn_filing/{$clientId}/{$doc}", 'public');
                
                // Original File Name
                $originalName = $file->getClientOriginalName();
                $path = "vatreturn_filing/{$clientId}/{$doc}/" . $originalName;
                $file->storeAs("vatreturn_filing/{$clientId}/{$doc}", $originalName, 'public');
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
    
        return redirect()->route('client.vatreturnfiling.index')->with('success', 'Updated successfully!');
    }

}

?>