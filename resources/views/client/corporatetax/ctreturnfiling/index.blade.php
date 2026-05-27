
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
                                <h3 class="page-title mb-4">Corporate Tax Return Filing</h3>
                            </div>
                            <div class="col-lg-6">
                                <div class="d-none d-lg-block">
                                </div>
                            </div>
                        </div>



                        {{-- Corporate Tax Return Filing — Activity Timeline --}}
@php
  $staticWhen = 'Jan 20, 2025 · 10:30 AM'; // static or dynamic timestamp
@endphp

<div class="activity-log card soft">
  <div class="card-body">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <h5 class="m-0">Corporate Tax Return Filing — Activity</h5>
      <span class="badge bg-light text-muted fw-normal">Updated {{ $staticWhen }}</span>
    </div>

    <ul class="timeline m-0 p-0 list-unstyled">
      @foreach($documents as $key => $label)
        @php
          $isDone = in_array($key, $uploadedDocuments ?? []);
          $dot    = $isDone ? 'bi bi-check-lg dot-success' : 'bi bi-x dot-warning';
          $pill   = $isDone ? 'badge-success' : 'badge-warning';
          $ctaCl  = $isDone ? 'dot-success' : 'dot-warning';
          $ctaTx  = $isDone ? 'Edit / View' : 'Upload';
          $ctaRt  = $isDone
                    ? route('client.corporatetaxreturnfiling.edit', ['doc' => $key])
                    : route('client.corporatetaxreturnfiling.create', ['doc' => $key]);
        @endphp

        <li class="timeline-item">
          <span class="timeline-line"></span>
          <span class="{{ $dot }}"></span>

          <div class="timeline-box">
            <div class="d-flex flex-wrap align-items-center justify-content-between">
              <div class="title">
                <div class="fw-semibold">{{ $label }}</div>
                <div class="muted small">Upload or edit {{ strtolower($label) }}</div>
              </div>

              <div class="d-flex gap-2 align-items-center">
                <span class="badge pill {{ $pill }}">{{ $isDone ? 'Completed' : 'Pending' }}</span>
                <span class="stamp">{{ $staticWhen }}</span>
                <a href="{{ $ctaRt }}" class="btn btn-sm {{ $ctaCl }}">{{ $ctaTx }}</a>
              </div>
            </div>
          </div>
        </li>
      @endforeach
    </ul>
  </div>
</div>

                        
                        
                        
                        
                    </div>
                </div>
            </div>
                <!-- end row-->

        </div> <!-- container -->

    </div> <!-- content -->

@include('layouts.footer')
