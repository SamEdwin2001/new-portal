
@include('layouts.header')
@php
    $documents = [
        'vat_trn_certificate' => 'VAT TRN Certificate',
        'sales_invoices' => 'Sales Invoices',
        'purchase_invoices' => 'Purchase Invoices',
        'bank_statement' => 'Bank Statement',
        'import_invoices' => 'Import Invoices',
        'fta_credentials' => 'FTA Credentials/UAE Pass',
        'accounting_software' => 'Accounting Software (Supporting documents)',
        'credit_debit_notes' => 'Credit Note and Debit Note (If applicable)',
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
        margin-top:10px;
    }
    /* Red button for Upload */


/* If you didn't add earlier timeline CSS, paste that block too */
.activity-log { border:1px solid #eef0f3; border-radius:14px; box-shadow:0 4px 18px rgba(16,24,40,.06); }
.timeline { position:relative; }
.timeline-item { position:relative; padding-left:2.25rem; margin-bottom:1rem; }
.timeline-line { position:absolute; left:15px; top:.75rem; bottom:-.75rem; width:2px; background:#e9edf2; }
.timeline-item:last-child .timeline-line { bottom:0; }



.bi-check-lg {
    position: absolute;
    left: 4px;
    border-radius: 50%;
    padding-left: 5px;
    padding-right: 5px;
    display: flex;
    align-items: center;
    padding-top: 5px;
    padding-bottom: 5px;
    font-size: 15px;
}
  
  .bi-x {
    position: absolute;
    left: 4px;
    border-radius: 50%;
    padding-left: 5px;
    padding-right: 5px;
    display: flex;
    align-items: center;
    padding-top: 5px;
    padding-bottom: 5px;
    font-size: 15px;
    font-weight: 900 !important;
}

.bi-x::before {
    content: "\f62a";
    font-weight: 900 !important;
}

    
.bi-check-lg::before {
    content: "\f633";
    font-weight: 900 !important;
}



.dot-success { background: #16A34A;font-weight:700;color:white; }
.dot-warning { background: #FEDF06;font-weight:700; }

.dot-success:hover { background: #16A34A;font-weight:700;color:white; }
.dot-warning:hover { background: #FEDF06;font-weight:700; }

.timeline-box { background:#fff; border:1px solid #eef0f3; border-radius:12px; padding:.85rem 1rem; transition:transform .15s, box-shadow .15s; }
.timeline-box:hover { transform:translateY(-1px); box-shadow:0 8px 22px rgba(16,24,40,.08); }
.muted { color:#6b7280; }
.badge.pill { padding:.35rem .6rem; border-radius:999px; font-weight:600; }
.badge-success { background:#e8f7ee; color:#1f7a3a; }
.badge-warning { background:#fff4e6; color:#a66800; }
.stamp { font-size:.82rem; color:#6b7280; border:1px dashed #e4e7eb; padding:.25rem .5rem; border-radius:8px; }
</style>

            <div class="px-3">
                <!-- Start Content-->
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="py-3 py-lg-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <h3 class="page-title mb-4">VAT Return Filing</h3>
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
                                            <a href="{{ route('client.vatreturnfiling.edit', ['doc' => $key]) }}" class="upload-btn" style="background-color: #31cb72;">Completed</a>
                                        @else
                                            <a href="{{ route('client.vatreturnfiling.create', ['doc' => $key]) }}" class="upload-btn" style="color:black">Upload</a>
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
