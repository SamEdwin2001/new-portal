@include('layouts.header')



<div class="px-3">
    <div class="container-fluid">

        <div class="py-3 py-lg-4">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="page-title mb-4">VAT Registration Status</h4>

                    @if($vatRegistration)
                    
                    @php
                        $badgeColor = match($vatRegistration->status) {
                            'Document Collected' => 'secondary',
                            'Processing' => 'primary',
                            'Submitted to FTA' => 'warning',
                            'Waiting for FTA' => 'info',
                            'FTA Approved' => 'success',
                            default => 'dark'
                        };
                    @endphp
                    
                        <div class="card shadow-sm" style="border-radius:16px">
                            <div class="card-body">
                                <!-- Show Status -->
                                <?php
                                /*
                                <h5 class="mb-3">Current Status:
                                    <span class="badge bg-info text-dark">{{ $vatRegistration->status }}</span>
                                </h5>
                                */
                                ?>
                                
                                <h5 class="mb-0">Current Status: 
                                    <span class="badge bg-{{ $badgeColor }}">{{ $vatRegistration->status }}</span>
                                </h5>
                                <br/>
                    
                                <!-- Show Uploaded Certificates -->
                                @php
                                    $certFiles = json_decode($vatRegistration->certificate_upload, true) ?? [];
                                @endphp
                    
                                @if(count($certFiles))
                                    <h5 class="mb-3">Download Certificates</h5>
                                    <ul class="list-group">
                                        @foreach ($certFiles as $file)
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank" class="text-decoration-none">
                                                    {{ basename($file) }}
                                                </a>
                                                <a href="{{ asset('storage/app/public/' . $file) }}" class="btn btn-sm btn-primary" download>
                                                    Download
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p>No certificates uploaded.</p>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            No VAT Registration data found.
                        </div>
                    @endif
                    
                </div>
            </div>
        </div>
    </div>
</div>


<style>
    li a{
        color: #000;
    }
</style>
@include('layouts.footer')
