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
        color: white !important;
    }
</style>
            <div class="px-3">
                <!-- Start Content-->
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="py-3 py-lg-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <h4 class="page-title mb-4">Vat Registration</h4>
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
                                    <p>Upload or edit {{ strtolower($label) }}</p>
                                </div>
                                <div class="card-action">
                                    @if(in_array($key, $uploadedDocuments))
                                        <a href="{{ route('client.vatregistration.edit', ['doc' => $key]) }}" class="upload-btn" style="background-color: #31cb72;">Completed</a>
                                    @else
                                        <a href="{{ route('client.vatregistration.create', ['doc' => $key]) }}" class="upload-btn">Upload</a>
                                    @endif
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

