
@include('layouts.header')
@php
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
        'ejari_tenancy_contract' => 'EJARI/Tenancy Contract',
        'employee_contracts' => 'Employee Contracts',
        'legal_expenses' => 'Legal Expense',
        'loan_repayment_schedule' => 'Loan Repayment Schedule',
        'related_party_transactions' => 'Related Party Transactions',
        'lou' => 'Letter of Undertaking (LOU)',
    ];

@endphp

<style>
     .upload-card {
        background: white !important;
    }
    .card-action a {
        color: white ;
        
    }
    
    .card-action{
        margin-top: 10px !important;
    }
</style>


            <div class="px-3">
                <!-- Start Content-->
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="py-3 py-lg-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <h3 class="page-title mb-4">Corporate Tax Return Filing</h3>
                            </div>
                            <div class="col-lg-6">
                                <div class="d-none d-lg-block">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            @foreach($documents as $key => $label)
                                <div class="col-lg-4 col-md-3 col-sm-6 mb-4">
                                <div class="upload-card" >
                                    <div class="card-content">
                                        <h4>{{ $label }}</h4>
                                        <h5>Upload or edit {{ strtolower($label) }}</h5>
                                    </div>
                                    <div class="card-action">
                                        @if(in_array($key, $uploadedDocuments))
                                            <a href="{{ route('client.corporatetaxreturnfiling.edit', ['doc' => $key]) }}" class="upload-btn" style="background-color: #31cb72;">Completed</a>
                                        @else
                                            <a href="{{ route('client.corporatetaxreturnfiling.create', ['doc' => $key]) }}" class="upload-btn" style="color:black">Upload</a>
                                        @endif
                                    </div>
                                </div>
                                    </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
                <!-- end row-->

        </div> <!-- container -->

    </div> <!-- content -->

@include('layouts.footer')
