<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Audit;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AuditController extends Controller
{
    public function index()
    {
        $clientId = Auth::guard('client')->id();
        $registration = Audit::where('client_id', $clientId)->first();

        $documents = [
            'trade_license'                     => 'Trade License',
            'moa'                               => 'MOA',
            'legal_expense_invoice'             => 'Legal Expense Invoice',   
            'passport'                          => 'Passport',
            'visa'                              => 'Visa',
            'emirates_id'                       => 'Emirates Id',
            'inventory_details'                 => 'Inventory Details',
            'share_respective_agreements'       => 'Share Respective Agreements',
            'share_loan_repayment_schedule'     => 'Share loan Repayment Schedule',
            'trade_receivable'                  => 'Trade Receivable',
            'trade_payable'                     => 'Trade Payable',
            'share_desposit_statement'          => 'Share Desposit Statement',
            'bank_statement'                    => 'Bank Statement',
            'related_party_documents'           => 'Related Party Documents',
            'fta_login_credentials'             => 'FTA Login Credentials',
            'fixed_assets'                      => 'Fixed Assets',
            'share_audit_report'                => 'Share Audit Report',
            'share_draft_balance_sheet'         => 'Share Draft Balance Sheet',
        ];
       
        $uploadedDocuments = [];
        if ($registration) {
            foreach ($documents as $key => $label) {
                if (!empty($registration->$key)) {
                    $uploadedDocuments[] = $key;
                }
            }
        }

        return view('client.audit.index', compact('documents', 'uploadedDocuments', 'registration'));
    }

    public function create($doc)
    {
        return view('client.audit.create', compact('doc'));
    }

    public function store(Request $request)
    {
        $clientId = Auth::guard('client')->id();
        $registration = Audit::firstOrNew(['client_id' => $clientId]);
    
        $fields = [
            'client_id',
            'trade_license',
            'moa',
            'legal_expense_invoice',
            'passport',
            'emirates_id', 
            'inventory_details', 
            'share_respective_agreements',
            'share_loan_repayment_schedule',
            'trade_receivable',
            'trade_payable',
            'share_desposit_statement',
            'bank_statement',
            'related_party_documents',
            'fta_login_credentials',
            'fixed_assets',
            'share_audit_report',
            'share_draft_balance_sheet',
        ];
        
        $rules = [];
        foreach ($fields as $field) {
            $rules[$field . '_files.*'] = 'mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048'; // Max 2MB per file
        }
    
        // $request->validate($rules);
        
        $request->validate($rules, [], [
            'trade_license'                     => 'Trade License',
            'moa'                               => 'MOA',
            'legal_expense_invoice'             => 'Legal Expense Invoice',   
            'passport'                          => 'Passport',
            'visa'                              => 'Visa',
            'emirates_id'                       => 'Emirates Id',
            'inventory_details'                 => 'Inventory Details',
            'share_respective_agreements'       => 'Share Respective Agreements',
            'share_loan_repayment_schedule'     => 'Share loan Repayment Schedule',
            'trade_receivable'                  => 'Trade Receivable',
            'trade_payable'                     => 'Trade Payable',
            'share_desposit_statement'          => 'Share Desposit Statement',
            'bank_statement'                    => 'Bank Statement',
            'related_party_documents'           => 'Related Party Documents',
            'fta_login_credentials'             => 'FTA Login Credentials',
            'fixed_assets'                      => 'Fixed Assets',
            'share_audit_report'                => 'Share Audit Report',
            'share_draft_balance_sheet'         => 'Share Draft Balance Sheet',
        ]);
        
        $hasAnyData = false;
        
        foreach ($fields as $field) {
            $text = $request->input($field);
            $files = [];
    
            if ($request->hasFile($field . '_files')) {
                foreach ($request->file($field . '_files') as $file) {
                    $files[] = $file->store("audit/{$clientId}/{$field}", 'public');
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
    
        return redirect()->route('client.audit.index')->with('success', 'Saved successfully!');
    }

    public function edit($doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = Audit::where('client_id', $clientId)->firstOrFail();
        return view('client.audit.edit', compact('doc', 'registration'));
    }

    public function update(Request $request, $doc)
    {
        $clientId = Auth::guard('client')->id();
        $registration = Audit::where('client_id', $clientId)->firstOrFail();
        
        $customLabels = [
            'trade_license'                     => 'Trade License',
            'moa'                               => 'MOA',
            'legal_expense_invoice'             => 'Legal Expense Invoice',   
            'passport'                          => 'Passport',
            'visa'                              => 'Visa',
            'emirates_id'                       => 'Emirates Id',
            'inventory_details'                 => 'Inventory Details',
            'share_respective_agreements'       => 'Share Respective Agreements',
            'share_loan_repayment_schedule'     => 'Share loan Repayment Schedule',
            'trade_receivable'                  => 'Trade Receivable',
            'trade_payable'                     => 'Trade Payable',
            'share_desposit_statement'          => 'Share Desposit Statement',
            'bank_statement'                    => 'Bank Statement',
            'related_party_documents'           => 'Related Party Documents',
            'fta_login_credentials'             => 'FTA Login Credentials',
            'fixed_assets'                      => 'Fixed Assets',
            'share_audit_report'                => 'Share Audit Report',
            'share_draft_balance_sheet'         => 'Share Draft Balance Sheet',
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
                $newFiles[] = $file->store("audit/{$clientId}/{$doc}", 'public');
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
    
        return redirect()->route('client.audit.index')->with('success', 'Updated successfully!');
    }
}
