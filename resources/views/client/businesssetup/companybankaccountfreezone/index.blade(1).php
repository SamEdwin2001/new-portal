
@include('layouts.header')
@php
    $documents = [
        'trade_license_copy'           => 'Trade License Copy',
        'moa'                          => 'MOA',
        'passport'                     => 'Passport Copy',
        'visa'                         => 'Visa Copy',
        'eid'                          => 'Emirates ID',
        'lease_agreement'              => 'Lease Agreement',
        'personal_bank_statement'      => 'Personal Bank Statement',
        'email'                        => 'Email',
        'uae_registered_mobile_number' => 'UAE Registered Mobile Number',
    ];
    
@endphp
<style>
     .upload-card {
        background: white !important;
    }
    .card-action a {
        color: white !important;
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
                                <h3 class="page-title mb-4">Company Bank Account Freezone</h3>
                            </div>
                            <div class="col-lg-6">
                                <div class="d-none d-lg-block">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            @foreach($documents as $key => $label)
                              <div class="col-lg-4 col-md-3 col-sm-6 mb-4">
                                <div class="upload-card">
                                    <div class="card-content">
                                        <h4>{{ $label }}</h4>
                                        <h5>Upload or edit {{ strtolower($label) }}</h5>
                                    </div>
                                    <div class="card-action">
                                        @if(in_array($key, $uploadedDocuments))
                                            <a href="{{ route('client.companybankaccountfreezone.edit', ['doc' => $key]) }}" class="upload-btn" style="background-color: #31cb72;">Completed</a>
                                        @else
                                            <a href="{{ route('client.companybankaccountfreezone.create', ['doc' => $key]) }}" class="upload-btn" style="color:black">Upload</a>
                                        @endif
                                    </div>
                                </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div><!-- end row-->
        </div> <!-- container -->
    </div> <!-- content -->
@include('layouts.footer')
