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
                            @if($existingDocuments->isNotEmpty() || !empty($dataFieldValue))
                                <form action="{{ route('client.corporatetaxregistration.update', ['doc' => $doc]) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="_method" value="PUT">
                                    
                                    <div class="mt-4">
                                        <strong>Current Files:</strong>
                                        @if($existingDocuments->isNotEmpty())
                                            @foreach($existingDocuments as $existingDocument)
                                                <div>
                                                    <a href="{{ asset('storage/app/public/' . $existingDocument->file_path) }}" target="_blank">View Uploaded File</a>
                                                </div>
                                            @endforeach
                                        @endif
                                        
                                        @if(in_array($doc, ['mobile_no', 'email', 'office_address', 'bank_details', 'fta_login']))
                                            <div class="mt-4">
                                                <label for="text_field_value">{{ ucwords(str_replace('_', ' ', $doc)) }}</label>
                                                <input type="text" name="text_field_value" value="{{ $dataFieldValue }}" class="form-control" placeholder="Enter {{ str_replace('_', ' ', $doc) }}">
                                            </div>
                                        @endif

                                        <label for="replace-file">Replace File:</label>
                                        <input type="checkbox" name="replace_file" id="replace-file">
                                    </div>
                        
                                    <div class="mt-4">
                                        <label for="{{ $doc }}_files">Upload New File (PDF/JPG/PNG):</label>
                                        <input type="file" name="{{ $doc }}_files[]" class="form-control" multiple>
                                        
                                        @if ($errors->has("{$doc}_files"))
                                            <div class="alert alert-danger mt-2">
                                                <ul>
                                                    @foreach ($errors->get("{$doc}_files") as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                        
                                        @if ($errors->any())
                                            <div class="alert alert-danger mt-2">
                                                <ul>
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    </div>
                                    <br/>
                        
                                    <button type="submit" class="submit-btn">Update Document</button>
                                </form>
                            @else
                                <p>No document found for {{ ucfirst($doc) }}. Please upload a new document.</p>
                            @endif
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
    <div class="container-fluid">
        <div class="py-3 py-lg-4">
            <div class="row">
                <div class="col-lg-6">
                    <h4 class="mb-3 text-capitalize">Edit {{ str_replace('_', ' ', $doc) }}</h4>
                </div>
                <div class="col-lg-6">
                    <div class="d-none d-lg-block">
                    </div>
                </div>
            </div>
            
            <div class="row">
                <form action="{{ route('client.corporatetaxregistration.update', $doc) }}" method="POST" enctype="multipart/form-data" style="background:white;border-radius:16px;padding:15px">
                    @csrf
                    @method('PUT')
    
                    @php
                        $raw = $registration->$doc ?? '';
                    
                        $text = '';
                        $files = [];
                    
                        if (is_string($raw) && str_starts_with($raw, '[')) {
                            // Old format: just file array
                            $files = json_decode($raw, true) ?? [];
                        } elseif (is_string($raw) && str_starts_with($raw, '{')) {
                            // New format: structured text + files
                            $value = json_decode($raw, true);
                            $text = $value['text'] ?? '';
                            $files = $value['files'] ?? [];
                        } elseif (is_string($raw)) {
                            // Old format: just plain text
                            $text = $raw;
                        }
                    @endphp
                    
                    {{-- Existing Files --}}
                    @if (!empty($files))
                        <div class="mb-4">
                            <strong>Current Files:</strong>
                            <ul>
                                @foreach ($files as $file)
                                    <?php /* <li><a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">View File</a></li> */ ?>
                                    <li>
                                        <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">
                                            {{ basename($file) }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    {{-- Text field --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">{{ ucwords(str_replace('_', ' ', $doc)) }} (Text)</label>
                        <input type="text" name="text_field_value" class="form-control" value="{{ $text }}">
                    </div>
    
    
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" name="replace_file" id="replace-file">
                        <label class="form-check-label" for="replace-file">Replace existing files</label>
                    </div>
    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Upload New Files(PDF/Image) — You can select multiple files</label>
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
    
                    <button type="submit" class="submit-btn">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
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

