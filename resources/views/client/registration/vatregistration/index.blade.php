<?php
/*

@include('layouts.header')


@php
    $documents = [
        'trade_license'     => 'Trade License',
        'moa'               => 'MOA',
        'passport'          => 'Passport copy of all the partners',
        'eid'               => 'Emirates ID of all the partners',
        'visa'              => 'Visa Copy of all the partners',
        'sales_invoice'     => 'Sales Invoices over 187,500 AED',
        'bank_ac_no'        => 'Bank A/c No',
        'bank_name'         => 'Bank Name',
        'mobile_no'         => 'Mobile No',
        'email_id'          => 'Email ID',
        'iban'              => 'IBAN',
        'office_address'    => 'Office Address with PO box',
        'bank_address'      => 'Bank Address',
    ];
    
@endphp

            <div class="px-3">
                <!-- Start Content-->
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="py-3 py-lg-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <h4 class="page-title mb-4"> Vat Registration</h4>
                            </div>
                            <div class="col-lg-6">
                                <div class="d-none d-lg-block">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                        
                        @foreach($documents as $key => $label)
                            <div class="upload-card">
                                <div class="card-content">
                                    <h5>{{ $label }}</h5>
                                    <p>Lorem ipsum dolor sit amet consectetur. Sagittis leo diam diam sociis sit volutpat id. Amet placerat aliquam id rhoncus pellentesque non vitae tortor.</p>
                                </div>
                                <div class="card-action">
                                    <a href="{{ route('client.vatregistration.create', ['doc' => $key]) }}"
                                       class="upload-btn btn btn-sm {{ in_array($key, $uploaded ?? []) ? 'btn-success' : 'btn-primary' }}">
                                       {{ in_array($key, $uploaded ?? []) ? 'Uploaded' : 'Upload File' }}
                                    </a>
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
*/
?>



@include('layouts.header')
@php
    $documents = [
        'trade_license'     => 'Trade License',
        'moa'               => 'MOA',
        'passport'          => 'Passport Copy of Partners',
        'eid'               => 'Emirates ID of Partners',
        'visa'              => 'Visa Copy of Partners',
        'sales_invoice'     => 'Sales Invoice',
        'bank_ac'           => 'Bank Accounts Details',
        'bank_name'         => 'Bank Name',
        'mobile_no'         => 'Mobile Number',
        'email'             => 'Email',
        'iban'              => 'IBAN',
        'office_address'    => 'Office Address',
        'bank_address'      => 'Bank Address',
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
    /* Card look */
.card.soft { border: 1px solid #eef0f3; border-radius: 14px; box-shadow: 0 4px 18px rgba(16,24,40,.06); }

/* Timeline */
.timeline { position: relative; }
.timeline-item { position: relative; padding-left: 2.25rem; margin-bottom: 1rem; }
.timeline-line {
  position: absolute; left: 15px; top: 0.75rem; bottom: -0.75rem; width: 2px; background: #e9edf2;
}
.timeline-item:last-child .timeline-line { bottom: 0; }
 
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

.timeline-box {
  background: #fff; border: 1px solid #eef0f3; border-radius: 12px; padding: .85rem 1rem;
  transition: transform .15s ease, box-shadow .15s ease;
}
.timeline-box:hover { transform: translateY(-1px); box-shadow: 0 8px 22px rgba(16,24,40,.08); }

.muted { color: #6b7280; }

/* Pills & stamps */
.badge.pill { padding: .35rem .6rem; border-radius: 999px; font-weight: 600; }
.badge-success { background: #e8f7ee; color: #1f7a3a; }
.badge-warning { background: #fff4e6; color: #a66800; }
.stamp { font-size: .82rem; color: #6b7280; border: 1px dashed #e4e7eb; padding: .25rem .5rem; border-radius: 8px; }

/* Buttons (uses Bootstrap classes if present) */
.btn-outline-dark { border-color: #0f172a; color: #0f172a; }
.btn-outline-dark:hover { background: #0f172a; color: #fff; }

</style>
            <div class="px-3">
                <!-- Start Content-->
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="py-3 py-lg-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <h3 class="page-title mb-4">Vat Registration</h3>
                            </div>
                            <div class="col-lg-6">
                                <div class="d-none d-lg-block">
                                    
                                </div>
                            </div>
                        </div>

    {{-- Activity Log – static date/time, better design --}}
@php
  // one static timestamp shown for all items
  $staticWhen = 'Jan 20, 2025 · 10:30 AM';
@endphp

<div class="activity-log card soft">
  <div class="card-body">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <h5 class="m-0">Activity Log</h5>
      <span class="badge bg-light text-muted fw-normal">Updated {{ $staticWhen }}</span>
    </div>

    <ul class="timeline m-0 p-0 list-unstyled">
      @foreach($documents as $key => $label)
        @php
          $isDone = in_array($key, $uploadedDocuments ?? []);
          $dot   = $isDone ? 'bi bi-check-lg dot-success' : 'bi bi-x  dot-warning';
          $pill  = $isDone ? 'badge-success' : 'badge-warning';
          $ctaCl = $isDone ? 'dot-success' : 'dot-warning';
          $ctaTx = $isDone ? 'Edit / View' : 'Upload';
          $ctaRt = $isDone ? route('client.vatregistration.edit', ['doc' => $key])
                           : route('client.vatregistration.create', ['doc' => $key]);
        @endphp

        <li class="timeline-item">
          <span class="timeline-line"></span>
          <span class=" {{ $dot }}"></span>

          <div class="timeline-box">
            <div class="d-flex flex-wrap align-items-center justify-content-between">
              <div class="title">
                <div class="fw-semibold">{{ $label }}</div>
                <div class="muted small">Upload or edit {{ strtolower($label) }}</div>
              </div>

              <div class="d-flex gap-2 align-items-center">
                <span class="badge pill {{ $pill }}">
                  {{ $isDone ? 'Completed' : 'Pending' }}
                </span>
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

