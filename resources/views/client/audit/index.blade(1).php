
@include('layouts.header')
@php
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
@endphp
 <style>
     .upload-card {
        background: white !important;
    }
    .card-action a {
        color: white ;
    }
    .card-action{
        margin-top: 10px;
    }
</style>

            <div class="px-3">
                <!-- Start Content-->
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="py-3 py-lg-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <h3 class="page-title mb-4">Audit</h3>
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
                                            <a href="{{ route('client.audit.edit', ['doc' => $key]) }}" class="upload-btn" style="background-color: #31cb72;">Completed</a>
                                        @else
                                            <a href="{{ route('client.audit.create', ['doc' => $key]) }}" class="upload-btn" style="color:black">Upload</a>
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
