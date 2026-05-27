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
                                <div class="d-none d-lg-block">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <!--
                            <form>
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">License back image</label>
                                    <div class="drop-zone" onclick="document.getElementById('backFile').click();">
                                    <i class="bi bi-cloud-upload"></i><br/>
                                    <small>Drop file here and click submit</small>
                                    <input type="file" id="backFile" hidden>
                                    </div>
                                </div>

                                <button type="submit" class="submit-btn">Submit</button>
                            </form>
                            -->
                            
                            <form action="{{ route('client.vatregistration.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                        
                                <input type="hidden" name="doc_type" value="{{ $doc }}">
                        
                                {{-- Only for fields 7–13 show optional input --}}
                                @if(in_array($doc, ['bank_ac_no', 'bank_name', 'mobile_no', 'email_id', 'iban', 'office_address', 'bank_address']))
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">Enter {{ ucwords(str_replace('_', ' ', $doc)) }}</label>
                                        <input type="text" class="form-control" name="doc_text">
                                    </div>
                                @endif
                                
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Upload Files (PDF/Image)</label>
                                    <input type="file" name="{{ $doc }}_files[]" class="form-control" multiple required>
                                </div>
                              
                        
                                <button type="submit" class="submit-btn">Submit</button>
                            </form>
                            
                        </div>
                    </div>
                </div>
            </div><!-- end row-->
        </div><!-- container -->
    </div><!-- content -->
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

                            <form action="{{ route('client.vatregistration.store') }}" method="POST" enctype="multipart/form-data" style="background:white;border-radius:16px;padding:15px">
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

@include('layouts.footer')

<style>
    .submit-btn{
        width: 12%;
    }
</style>
