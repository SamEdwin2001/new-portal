@include('layouts.admin.header')

<div class="row">
    <div class="col-xl-12">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">Visa Application</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <tbody>

                            <tr>
                                <td class="fw-bold text-dark">Trade License Copy</td>
                                <td>
                                    @php
                                        $tradelicense = json_decode($visaapplication->trade_license_copy, true);
                                    @endphp
                                    @if (is_array($tradelicense))
                                        <strong>Text:</strong> {{ $tradelicense['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($tradelicense['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Visa</td>
                                <td>
                                    @php
                                        $visa = json_decode($visaapplication->visa_type, true);
                                    @endphp
                                    @if (is_array($visa))
                                        <strong>Text:</strong> {{ $visa['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($visa['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Passport Copy</td>
                                <td>
                                    @php
                                        $passport = json_decode($visaapplication->passport_copy, true);
                                    @endphp
                                    @if (is_array($passport))
                                        <strong>Text:</strong> {{ $passport['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($passport['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">White Background Photo</td>
                                <td>
                                    @php
                                        $white_background = json_decode($visaapplication->white_background_photo, true);
                                    @endphp
                                    @if (is_array($white_background))
                                        <strong>Text:</strong> {{ $white_background['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($white_background['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Offer Letter</td>
                                <td>
                                    @php
                                        $offerletter = json_decode($visaapplication->offer_letter, true);
                                    @endphp
                                    @if (is_array($offerletter))
                                        <strong>Text:</strong> {{ $offerletter['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($offerletter['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Visa Cancellation Copy</td>
                                <td>
                                    @php
                                        $visa = json_decode($visaapplication->visa_cancellation_copy, true);
                                    @endphp
                                    @if (is_array($visa))
                                        <strong>Text:</strong> {{ $visa['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($visa['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Status</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.visaapplication.updatestatus', $visaapplication->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group w-50">
                                            <select name="status" class="form-select">
                                                <option value="">Select Status</option>
                                                <option value="Document Collected" {{ $visaapplication->status == 'Document Collected' ? 'selected' : '' }}>Document Collected</option>
                                                <option value="Processing" {{ $visaapplication->status == 'Processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="Submitted to FTA" {{ $visaapplication->status == 'Submitted to FTA' ? 'selected' : '' }}>Submitted to FTA</option>
                                                <option value="Waiting for FTA" {{ $visaapplication->status == 'Waiting for FTA' ? 'selected' : '' }}>Waiting for FTA</option>
                                                <option value="FTA Approved" {{ $visaapplication->status == 'FTA Approved' ? 'selected' : '' }}>FTA Approved</option>
                                            </select>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Certificate Upload</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.visaapplication.uploadcertificate', $visaapplication->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-2">
                                        <input type="file" name="certificate_upload[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.csv,.doc,.docx,.txt">
                                        </div>
                                        <button type="submit" class="btn btn-success">Upload</button>
                                    </form>
                            
                                    @php
                                        $certFiles = json_decode($visaapplication->certificate_upload, true) ?? [];
                                    @endphp
                            
                                    @if(count($certFiles))
                                        <div class="mt-3">
                                            @foreach ($certFiles as $file)
                                                <div class="d-flex justify-content-between align-items-center bg-light p-2 mb-1 rounded">
                                                    <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a>
                                                    <form method="POST" action="{{ route('admin.visaapplication.certificate.delete', $visaapplication->id) }}" class="ms-3">
                                                        @csrf
                                                        @method('DELETE')
                                                        <input type="hidden" name="file" value="{{ $file }}">
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this file?')">Delete</button>
                                                    </form>
                                                </div>
                                            @endforeach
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
                                </td>
                            </tr>
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.admin.footer')



<style>
    .table td {
        vertical-align: middle;
        padding: 12px 8px;
    }
    .fw-bold {
        font-weight: bold;
    }
</style>
