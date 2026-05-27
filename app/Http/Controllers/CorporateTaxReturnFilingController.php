<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\CorporateTaxReturnFiling;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CorporateTaxReturnFilingController extends Controller
{
    public function index()
    {
        $clientId = Auth::guard('client')->id();
        $registration = CorporateTaxReturnFiling::where('client_id', $clientId)->first();

        $documents = [
            'ct_trn_certificate' => 'CT TRN Certificate',
            'sales_invoices' => 'Sales invoices',
            'purchase_invoices' => 'Purchase invoices',
            'bank_statement' => 'Bank Statement',
            'fta_credentials' => 'FTA Credentials/UAE Pass',
            'accounting_software' => 'Accounting Software (Supporting documents)',
            'credit_debit_notes' => 'Credit note and Debit Note (If applicable)',
            'audit_report_or_fs' => 'Audit Report or Financial Statement (If Applicable)',
            'trial_balance_pl' => 'Trial Balance, P&L (Profit and Loss Statement, Balance Sheet or Book Access)',
            'ejari_tenancy_contract' => 'Ejari/Tenancy Contract',
            'employee_contracts' => 'Employee Contracts',
            'legal_expenses' => 'Legal Expense',
            'loan_repayment_schedule' => 'Loan Repayment Schedule',
            'related_party_transactions' => 'Related Party Transactions',
            'lou' => 'Letter of Undertaking (LOU)',
        ];

       
       
        $uploadedDocuments = [];
        if ($registration) {
            foreach ($documents as $key => $label) {
                if (!empty($registration->$key)) {
                    $uploadedDocuments[] = $key;
                }
            }
        }

        return view('client.corporatetax.ctreturnfiling.index', compact('documents', 'uploadedDocuments', 'registration'));
    }

    public function create($doc)
    {
        return view('client.corporatetax.ctreturnfiling.create', compact('doc'));
    }
    
    public function store(Request $request)
    {
        $clientId = Auth::guard('client')->id();
        $registration = CorporateTaxReturnFiling::firstOrNew(['client_id' => $clientId]);
    
        $fields = [
            'ct_trn_certificate',
            'sales_invoices',
            'purchase_invoices',
            'bank_statement',
            'fta_credentials',
            'accounting_software',
            'credit_debit_notes',
            'audit_report_or_fs',
            'trial_balance_pl',
            'ejari_tenancy_contract',
            'employee_contracts',
            'legal_expenses',
            'loan_repayment_schedule',
            'related_party_transactions',
            'lou',
        ];

        $rules = [];
        foreach ($fields as $field) {
            $rules[$field . '_files.*'] = 'mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048'; // Max 2MB per file
        }
    
        // $request->validate($rules);
        
        $request->validate($rules, [], [
            'ct_trn_certificate.*'         => 'CT TRN Certificate',
            'sales_invoices.*'             => 'Sales invoices',
            'purchase_invoices.*'          => 'Purchase invoices',
            'bank_statement.*'             => 'Bank Statement',
            'fta_credentials.*'            => 'FTA Credentials/UAE Pass',
            'accounting_software.*'        => 'Accounting Software (Supporting documents)',
            'credit_debit_notes.*'         => 'Credit note and Debit Note (If applicable)',
            'audit_report_or_fs.*'         => 'Audit Report or Financial Statement (If Applicable)',
            'trial_balance_pl.*'           => 'Trial Balance, P&L (Profit and Loss Statement, Balance Sheet or Book Access)',
            'ejari_tenancy_contract.*'     => 'Ejari/Tenancy Contract',
            'employee_contracts.*'         => 'Employee Contracts',
            'legal_expenses.*'             => 'Legal Expense',
            'loan_repayment_schedule.*'    => 'Loan Repayment Schedule',
            'related_party_transactions.*' => 'Related Party Transactions',
            'lou.*'                        => 'Letter of Undertaking (LOU)',
        ]);
        
        $hasAnyData = false;
        
        foreach ($fields as $field) {
            $text = $request->input($field);
            $files = [];
    
            if ($request->hasFile($field . '_files')) {
                foreach ($request->file($field . '_files') as $file) {
                    // Encrypt
                    // $files[] = $file->store("corporatetax_return_filing/{$clientId}/{$field}", 'public');
                    
                    // Original File Name
                    $originalName = $file->getClientOriginalName();
                    $path = "corporatetax_return_filing/{$clientId}/{$field}/" . $originalName;
                    $file->storeAs("corporatetax_return_filing/{$clientId}/{$field}", $originalName, 'public');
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
    
        return redirect()->route('client.corporatetaxreturnfiling.index')->with('success', 'Saved successfully!');
    }


    public function edit($doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = CorporateTaxReturnFiling::where('client_id', $clientId)->firstOrFail();
        return view('client.corporatetax.ctreturnfiling.edit', compact('doc', 'registration'));
    }
    
    
    public function update(Request $request, $doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = CorporateTaxReturnFiling::where('client_id', $clientId)->firstOrFail();
        
        $customLabels = [
            'ct_trn_certificate.*'         => 'CT TRN Certificate',
            'sales_invoices.*'             => 'Sales invoices',
            'purchase_invoices.*'          => 'Purchase invoices',
            'bank_statement.*'             => 'Bank Statement',
            'fta_credentials.*'            => 'FTA Credentials/UAE Pass',
            'accounting_software.*'        => 'Accounting Software (Supporting documents)',
            'credit_debit_notes.*'         => 'Credit note and Debit Note (If applicable)',
            'audit_report_or_fs.*'         => 'Audit Report or Financial Statement (If Applicable)',
            'trial_balance_pl.*'           => 'Trial Balance, P&L (Profit and Loss Statement, Balance Sheet or Book Access)',
            'ejari_tenancy_contract.*'     => 'Ejari/Tenancy Contract',
            'employee_contracts.*'         => 'Employee Contracts',
            'legal_expenses.*'             => 'Legal Expense',
            'loan_repayment_schedule.*'    => 'Loan Repayment Schedule',
            'related_party_transactions.*' => 'Related Party Transactions',
            'lou.*'                        => 'Letter of Undertaking (LOU)',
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
                // $newFiles[] = $file->store("corporatetax_return_filing/{$clientId}/{$doc}", 'public');
                
                // Original File Name
                $originalName = $file->getClientOriginalName();
                $path = "corporatetax_return_filing/{$clientId}/{$doc}/" . $originalName;
                $file->storeAs("corporatetax_return_filing/{$clientId}/{$doc}", $originalName, 'public');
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
    
        return redirect()->route('client.corporatetaxreturnfiling.index')->with('success', 'Updated successfully!');
    }

}

?>