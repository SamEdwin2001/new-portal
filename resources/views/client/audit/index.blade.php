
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
                                <h3 class="page-title mb-4">Audit</h3>
                            </div>
                            <div class="col-lg-6">
                                <div class="d-none d-lg-block">
                                </div>
                            </div>
                        </div>




{{-- Audit – Activity Timeline --}}
@php
  $staticWhen = 'Jan 20, 2025 · 10:30 AM'; // or your dynamic timestamp
@endphp

<div class="activity-log card soft">
  <div class="card-body">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <h5 class="m-0">Audit — Activity</h5>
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
                    ? route('client.audit.edit', ['doc' => $key])
                    : route('client.audit.create', ['doc' => $key]);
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
