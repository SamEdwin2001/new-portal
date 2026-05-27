<?php
/*
@include('layouts.header')

<div class="px-3">
    <!-- Start Content-->
    <div class="container-fluid">
        <!-- start page title -->
        <div class="py-3 py-lg-4">
            <div class="row">
                <div class="col-lg-6">
                    <h4 class="mb-3 text-capitalize">Upload {{ str_replace('_', ' ', $doc) }}</h4>
                </div>
                <div class="col-lg-6">
                    <div class="d-none d-lg-block"></div>
                </div>
            </div>

            <div class="row">
                <form action="{{ route('client.corporatetaxregistration.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    @if(in_array($doc, ['mobile_no', 'email', 'office_address', 'bank_details', 'fta_login']))
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Enter {{ ucwords(str_replace('_', ' ', $doc)) }}</label>
                            <input type="text" class="form-control" name="{{ $doc }}">
                        </div>
                    @endif

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Upload Files (PDF/Image)</label>
                        <input type="file" name="{{ $doc }}_files[]" class="form-control" multiple {{ in_array($doc, ['mobile_no', 'email', 'office_address', 'bank_details', 'fta_login']) ? '' : 'required' }}>

                        <!-- If no document exists, prompt user to upload the document -->
                        <p>No file uploaded. Please upload your {{ ucfirst($doc) }} document.</p>
                    </div>
                    
                    @if ($errors->any())
                        <div class="alert alert-danger mt-2">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <button type="submit" class="submit-btn">Submit</button
                </form>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')

*/
?>

@include('layouts.header')

            <div class="px-3">
                <!-- Start Content-->
                <div class="container-fluid">
                    <!-- start page title -->
                    <div class="py-3 py-lg-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <h4 class="mb-3 text-capitalize">Upload {{ str_replace('_', ' ', $doc) }}</h4>
                                
                            </div>
                            <div class="col-lg-6">
                                <div class="d-none d-lg-block">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">

                            <form action="{{ route('client.corporatetaxregistration.store') }}" method="POST" enctype="multipart/form-data" style="background:white;border-radius:16px;padding:15px" >
                                @csrf
                                <input type="hidden" name="field" value="{{ $doc }}">
                
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Enter {{ ucwords(str_replace('_', ' ', $doc)) }}</label>
                                    <input type="text" class="form-control" name="{{ $doc }}" placeholder="Enter text (optional)">
                                </div>
                
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Upload Files (PDF/Image) — You can select multiple files</label>
                                    <input type="file" name="{{ $doc }}_files[]" class="form-control" multiple
                                    accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="text-muted">Hold Ctrl (Windows) or Command (Mac) to select multiple files.</small>
                                </div>
                                
                                @if ($errors->any())
                                    <div class="alert alert-danger mt-2">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                
                                <button type="submit" class="submit-btn">Submit</button>
                            </form>
                            
                        </div>
                    </div>
                </div>
            </div><!-- end row-->
        </div><!-- container -->
    </div><!-- content -->


<style>
    .submit-btn{
        width: 12% !important;
    }
    li a{
        color: #000;
    }
</style>

@include('layouts.footer')

