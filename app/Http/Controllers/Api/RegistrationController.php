<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Audit;
use App\Models\BookKeepingBacklog;
use App\Models\BookKeepingCtfiling;
use App\Models\BookKeepingService;
use App\Models\BookKeepingVatfiling;
use App\Models\BusinessSetupNewToCountry;
use App\Models\BusinessSetupUaeResident;
use App\Models\Client;
use App\Models\CompanyBankAccountFreezone;
use App\Models\CompanyBankAccountMainland;
use App\Models\CorporateTaxRegistration;
use App\Models\CorporateTaxReturnFiling;
use App\Models\CustomRegistration;
use App\Models\GoAmlRegistration;
use App\Models\TradeLicenseRenewal;
use App\Models\VatRegistration;
use App\Models\VatReturnFiling;
use App\Models\VisaApplication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class RegistrationController extends Controller
{
    private const MODULES = [
        'vat' => [
            'title'         => 'VAT Registration',
            'model'         => VatRegistration::class,
            'storage_dir'   => 'vat_registrations',
            'documents'     => [
                'trade_license'  => 'Trade License',
                'moa'            => 'MOA',
                'passport'       => 'Passport Copy of Partners',
                'eid'            => 'Emirates ID of Partners',
                'visa'           => 'Visa Copy of Partners',
                'sales_invoice'  => 'Sales Invoice',
                'bank_ac'        => 'Bank Accounts Details',
                'bank_name'      => 'Bank Name',
                'mobile_no'      => 'Mobile Number',
                'email'          => 'Email',
                'iban'           => 'IBAN',
                'office_address' => 'Office Address',
                'bank_address'   => 'Bank Address',
            ],
        ],
        'corporate_tax' => [
            'title'       => 'Corporate Tax Registration',
            'model'       => CorporateTaxRegistration::class,
            'storage_dir' => 'corporate_tax_registrations',
            'documents'   => [
                'trade_license'  => 'Trade License',
                'moa'            => 'MOA or AOA',
                'passport'       => 'Passport Copy of Partners',
                'eid'            => 'Emirates ID of Partners',
                'visa'           => 'Visa Copy of Partners',
                'office_address' => 'Office Address with PO Box',
                'bank_details'   => 'Bank Details',
                'fta_login'      => 'FTA Login Credentials',
                'mobile_no'      => 'Mobile Number',
                'email'          => 'Email ID',
            ],
        ],
        'custom' => [
            'title'       => 'Custom Registration',
            'model'       => CustomRegistration::class,
            'storage_dir' => 'custom_registrations',
            'documents'   => [
                'trade_license'  => 'Trade License',
                'moa'            => 'MOA',
                'passport'       => 'Passport Copy',
                'eid'            => 'Emirates ID',
                'visa'           => 'Visa Copy',
                'mobile_no'      => 'Mobile Number',
                'email'          => 'Email ID',
                'office_address' => 'Office Address with PO Box',
            ],
        ],
        'goaml' => [
            'title'       => 'GoAML Registration',
            'model'       => GoAmlRegistration::class,
            'storage_dir' => 'goaml_registrations',
            'documents'   => [
                'trade_license'      => 'Trade License',
                'moa'                => 'MOA',
                'passport'           => 'Passport Copy',
                'eid'                => 'Emirates ID',
                'visa'               => 'Visa Copy',
                'mobile_no'          => 'Mobile Number',
                'email'              => 'Email ID',
                'representative_doc' => 'Passport copy and Emirates ID of a Representative',
                'bic'                => 'Bank Details',
            ],
        ],
        'vat_return' => [
            'title'       => 'VAT Return Filing',
            'model'       => VatReturnFiling::class,
            'storage_dir' => 'vatreturn_filing',
            'documents'   => [
                'vat_trn_certificate'  => 'VAT TRN Certificate',
                'sales_invoices'       => 'Sales Invoices',
                'purchase_invoices'    => 'Purchase Invoices',
                'bank_statement'       => 'Bank Statement',
                'import_invoices'      => 'Import Invoices',
                'fta_credentials'      => 'FTA Credentials / UAE Pass',
                'accounting_software'  => 'Accounting Software (Supporting documents)',
                'credit_debit_notes'   => 'Credit Note and Debit Note (If applicable)',
            ],
        ],
        'ct_return' => [
            'title'       => 'Corporate Tax Return Filing',
            'model'       => CorporateTaxReturnFiling::class,
            'storage_dir' => 'corporatetax_return_filing',
            'documents'   => [
                'ct_trn_certificate'         => 'CT TRN Certificate',
                'sales_invoices'             => 'Sales Invoices',
                'purchase_invoices'          => 'Purchase Invoices',
                'bank_statement'             => 'Bank Statement',
                'fta_credentials'            => 'FTA Credentials / UAE Pass',
                'accounting_software'        => 'Accounting Software (Supporting documents)',
                'credit_debit_notes'         => 'Credit Note and Debit Note (If applicable)',
                'audit_report_or_fs'         => 'Audit Report or Financial Statement (If Applicable)',
                'trial_balance_pl'           => 'Trial Balance, P&L / Balance Sheet / Book Access',
                'ejari_tenancy_contract'     => 'Ejari / Tenancy Contract',
                'employee_contracts'         => 'Employee Contracts',
                'legal_expenses'             => 'Legal Expense',
                'loan_repayment_schedule'    => 'Loan Repayment Schedule',
                'related_party_transactions' => 'Related Party Transactions',
                'lou'                        => 'Letter of Undertaking (LOU)',
            ],
        ],
        'audit' => [
            'title'       => 'Audit',
            'model'       => Audit::class,
            'storage_dir' => 'audit',
            'documents'   => [
                'trade_license'                 => 'Trade License',
                'moa'                           => 'MOA',
                'legal_expense_invoice'         => 'Legal Expense Invoice',
                'passport'                      => 'Passport',
                'visa'                          => 'Visa',
                'emirates_id'                   => 'Emirates ID',
                'inventory_details'             => 'Inventory Details',
                'share_respective_agreements'   => 'Share Respective Agreements',
                'share_loan_repayment_schedule' => 'Share Loan Repayment Schedule',
                'trade_receivable'              => 'Trade Receivable',
                'trade_payable'                 => 'Trade Payable',
                'share_desposit_statement'      => 'Share Deposit Statement',
                'bank_statement'                => 'Bank Statement',
                'related_party_documents'       => 'Related Party Documents',
                'fta_login_credentials'         => 'FTA Login Credentials',
                'fixed_assets'                  => 'Fixed Assets',
                'share_audit_report'            => 'Share Audit Report',
                'share_draft_balance_sheet'     => 'Share Draft Balance Sheet',
            ],
        ],
        'bk_backlog' => [
            'title'       => 'Book Keeping — Backlog',
            'model'       => BookKeepingBacklog::class,
            'storage_dir' => 'bookkeeping_backlog',
            'documents'   => [
                'trade_license'            => 'Trade License',
                'moa'                      => 'MOA',
                'emirates_id'              => 'Emirates ID',
                'visa_copy'                => 'Visa Copy',
                'sales_invoices'           => 'Sales Invoices',
                'bank_ac_number'           => 'Bank AC Number',
                'sales_purchases'          => 'Sales Purchase',
                'privious_vat_submission'  => 'Previous VAT Submission',
            ],
        ],
        'bk_services' => [
            'title'       => 'Book Keeping — Services',
            'model'       => BookKeepingService::class,
            'storage_dir' => 'bookkeeping_service',
            'documents'   => [
                'trade_license'      => 'Trade License',
                'moa'                => 'MOA',
                'aoa'                => 'AOA',
                'eid'                => 'EID',
                'upfront_payment'    => 'Upfront Payment',
                'login_credentials'  => 'Login Credentials',
                'bank_ac_number'     => 'Bank AC Number',
                'sales_purchases'    => 'Sales, Purchases & Expenses',
                'salary_labour'      => 'Salary / Labour',
                'rent_ejari'         => 'Rent / Ejari',
                'login_creadentials' => 'Login Credentials (alt)',
            ],
        ],
        'bk_vatfiling' => [
            'title'       => 'Book Keeping — VAT Filing',
            'model'       => BookKeepingVatfiling::class,
            'storage_dir' => 'bookkeeping_vatfiling',
            'documents'   => [
                'trade_license'      => 'Trade License',
                'moa'                => 'MOA',
                'aoa'                => 'AOA',
                'eid'                => 'EID',
                'bank_ac_number'     => 'Bank AC Number',
                'sales_purchases'    => 'Sales, Purchases & Expenses',
                'login_creadentials' => 'Login Credentials',
            ],
        ],
        'bk_ctfiling' => [
            'title'       => 'Book Keeping — CT Filing',
            'model'       => BookKeepingCtfiling::class,
            'storage_dir' => 'bookkeeping_ctfiling',
            'documents'   => [
                'trade_license'      => 'Trade License',
                'moa'                => 'MOA',
                'aoa'                => 'AOA',
                'eid'                => 'EID',
                'bank_ac_number'     => 'Bank AC Number',
                'sales_purchases'    => 'Sales, Purchases & Expenses',
                'login_creadentials' => 'Login Credentials',
                'audited_bs'         => 'Audited Balance Sheet',
            ],
        ],
        'bs_new_country' => [
            'title'       => 'Business Setup — New to Country',
            'model'       => BusinessSetupNewToCountry::class,
            'storage_dir' => 'businesssetup_newtocountry',
            'documents'   => [
                'passport_copy'          => 'Passport Copy',
                'white_background_photo' => 'White Background Photo',
                'visa_copy'              => 'Visa Copy',
                'mobile_number'          => 'Mobile Number',
                'email'                  => 'Email',
            ],
        ],
        'bs_uae_resident' => [
            'title'       => 'Business Setup — UAE Resident',
            'model'       => BusinessSetupUaeResident::class,
            'storage_dir' => 'businesssetup_uaeresident',
            'documents'   => [
                'passport_copy'          => 'Passport Copy',
                'white_background_photo' => 'White Background Photo',
                'eid'                    => 'Emirates ID',
                'visa'                   => 'Visa Copy',
                'mobile_number'          => 'Mobile Number',
                'email'                  => 'Email',
            ],
        ],
        'trade_license_renewal' => [
            'title'       => 'Trade License Renewal',
            'model'       => TradeLicenseRenewal::class,
            'storage_dir' => 'tradelicense_renewal',
            'documents'   => [
                'trade_license_copy' => 'Trade License Copy',
                'ejari_copy'         => 'Ejari Copy',
                'mobile_number'      => 'Mobile Number',
                'email'              => 'Email',
            ],
        ],
        'bank_mainland' => [
            'title'       => 'Bank Account — Mainland',
            'model'       => CompanyBankAccountMainland::class,
            'storage_dir' => 'company_bankaccount_mainland',
            'documents'   => [
                'trade_license_copy'           => 'Trade License Copy',
                'moa'                          => 'MOA',
                'passport'                     => 'Passport Copy',
                'visa'                         => 'Visa Copy',
                'eid'                          => 'Emirates ID',
                'ejari_copy'                   => 'Ejari Copy',
                'personal_bank_statement'      => 'Personal Bank Statement',
                'email'                        => 'Email',
                'uae_registered_mobile_number' => 'UAE Registered Mobile Number',
            ],
        ],
        'bank_freezone' => [
            'title'       => 'Bank Account — Freezone',
            'model'       => CompanyBankAccountFreezone::class,
            'storage_dir' => 'company_bankaccount_freezone',
            'documents'   => [
                'trade_license_copy'           => 'Trade License Copy',
                'moa'                          => 'MOA',
                'passport'                     => 'Passport Copy',
                'visa'                         => 'Visa Copy',
                'eid'                          => 'Emirates ID',
                'lease_agreement'              => 'Lease Agreement',
                'personal_bank_statement'      => 'Personal Bank Statement',
                'email'                        => 'Email',
                'uae_registered_mobile_number' => 'UAE Registered Mobile Number',
            ],
        ],
        'visa_application' => [
            'title'       => 'Visa Application',
            'model'       => VisaApplication::class,
            'storage_dir' => 'visa_application',
            'documents'   => [
                'trade_license_copy'     => 'Trade License Copy',
                'visa_type'              => 'Visa Copy',
                'passport_copy'          => 'Passport Copy',
                'white_background_photo' => 'White Background Photo',
                'offer_letter'           => 'Offer Letter',
                'visa_cancellation_copy' => 'Visa Cancellation Copy',
            ],
        ],
    ];

    public function index(Request $request, string $module): JsonResponse
    {
        $config = self::MODULES[$module] ?? null;
        if (!$config) {
            return response()->json(['message' => 'Unknown module.'], 404);
        }

        $user = $request->user();
        if (!$user instanceof Client) {
            return response()->json(['message' => 'Forbidden: client token required.'], 403);
        }

        $modelClass = $config['model'];
        $registration = $modelClass::where('client_id', $user->id)->first();

        $documents = [];
        foreach ($config['documents'] as $key => $label) {
            $data = $this->parseFieldData($registration?->$key);
            $isCompleted = !empty($data['text']) || !empty($data['files']);

            $documents[] = [
                'key'    => $key,
                'label'  => $label,
                'status' => $isCompleted ? 'completed' : 'pending',
                'text'   => $data['text'],
                'files'  => array_map(fn($p) => [
                    'path' => $p,
                    'url'  => $this->fileUrl($p),
                    'name' => basename($p),
                ], $data['files']),
            ];
        }

        return response()->json([
            'module'      => $module,
            'title'       => $config['title'],
            'updated_at'  => $registration?->updated_at,
            'documents'   => $documents,
        ]);
    }

    public function show(Request $request, string $module, string $doc): JsonResponse
    {
        $config = self::MODULES[$module] ?? null;
        if (!$config || !isset($config['documents'][$doc])) {
            return response()->json(['message' => 'Unknown module or doc.'], 404);
        }

        $user = $request->user();
        if (!$user instanceof Client) {
            return response()->json(['message' => 'Forbidden: client token required.'], 403);
        }

        $modelClass = $config['model'];
        $registration = $modelClass::where('client_id', $user->id)->first();
        $data = $this->parseFieldData($registration?->$doc);

        return response()->json([
            'module' => $module,
            'doc'    => $doc,
            'label'  => $config['documents'][$doc],
            'text'   => $data['text'],
            'files'  => array_map(fn($p) => [
                'path' => $p,
                'url'  => $this->fileUrl($p),
                'name' => basename($p),
            ], $data['files']),
            'updated_at' => $registration?->updated_at,
        ]);
    }

    public function store(Request $request, string $module, string $doc): JsonResponse
    {
        $config = self::MODULES[$module] ?? null;
        if (!$config || !isset($config['documents'][$doc])) {
            return response()->json(['message' => 'Unknown module or doc.'], 404);
        }

        $user = $request->user();
        if (!$user instanceof Client) {
            return response()->json(['message' => 'Forbidden: client token required.'], 403);
        }

        $request->validate([
            'text_field_value' => 'nullable|string',
            'files'            => 'nullable|array',
            'files.*'          => 'file|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:8192',
            'replace_file'     => 'nullable|boolean',
        ]);

        $modelClass = $config['model'];
        $registration = $modelClass::firstOrNew(['client_id' => $user->id]);
        if (!$registration->exists) {
            $registration->client_id = $user->id;
            $registration->save();
        }

        $existing = $this->parseFieldData($registration->$doc);
        $hasAnyData = false;

        if ($request->filled('text_field_value')) {
            $existing['text'] = $request->input('text_field_value');
            $hasAnyData = true;
        }

        $replace = (bool) $request->input('replace_file');

        if ($request->hasFile('files')) {
            $newFiles = [];
            foreach ($request->file('files') as $file) {
                $originalName = $file->getClientOriginalName();
                $relativeDir  = "{$config['storage_dir']}/{$user->id}/{$doc}";
                $file->storeAs($relativeDir, $originalName, 'public');
                $newFiles[] = "{$relativeDir}/{$originalName}";
            }

            if ($replace) {
                foreach ($existing['files'] as $oldFile) {
                    if (Storage::disk('public')->exists($oldFile)) {
                        Storage::disk('public')->delete($oldFile);
                    }
                }
                $existing['files'] = $newFiles;
            } else {
                $existing['files'] = array_values(array_unique(array_merge($existing['files'], $newFiles)));
            }
            $hasAnyData = true;
        }

        if (!$hasAnyData) {
            return response()->json([
                'message' => 'Please provide text or upload at least one file.',
            ], 422);
        }

        $registration->$doc = json_encode($existing);
        $registration->save();

        return response()->json([
            'message' => 'Saved successfully.',
            'doc'     => $doc,
            'text'    => $existing['text'],
            'files'   => array_map(fn($p) => [
                'path' => $p,
                'url'  => $this->fileUrl($p),
                'name' => basename($p),
            ], $existing['files']),
        ]);
    }

    private function parseFieldData($raw): array
    {
        if (empty($raw)) {
            return ['text' => '', 'files' => []];
        }

        $decoded = json_decode((string) $raw, true);
        if (is_array($decoded) && (array_key_exists('text', $decoded) || array_key_exists('files', $decoded))) {
            return [
                'text'  => (string) ($decoded['text'] ?? ''),
                'files' => is_array($decoded['files'] ?? null) ? $decoded['files'] : [],
            ];
        }

        return ['text' => (string) $raw, 'files' => []];
    }

    private function fileUrl(string $path): string
    {
        $segments = array_map('rawurlencode', explode('/', ltrim($path, '/')));
        return URL::to('storage/' . implode('/', $segments));
    }
}
