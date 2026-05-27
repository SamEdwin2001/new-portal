@include('layouts.employee.header')

<div class="row">
    <div class="col-xl-12">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">Visa Application Details</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <tbody>
                            <!-- Trade License Copy -->
                            <tr>
                                <td class="fw-bold text-dark">Trade License Copy</td>
                                <td>
                                    @php
                                        $trade_license_copy = json_decode($visaapplication->trade_license_copy, true);
                                    @endphp
                                    @if (is_array($trade_license_copy))
                                        <strong>Text:</strong> {{ $trade_license_copy['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($trade_license_copy['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- Visa Type -->
                            <tr>
                                <td class="fw-bold text-dark">Visa Type</td>
                                <td>
                                    @php
                                        $visa_type = json_decode($visaapplication->visa_type, true);
                                    @endphp
                                    @if (is_array($visa_type))
                                        <strong>Text:</strong> {{ $visa_type['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($visa_type['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- Passport Copy -->
                            <tr>
                                <td class="fw-bold text-dark">Passport Copy</td>
                                <td>
                                    @php
                                        $passport_copy = json_decode($visaapplication->passport_copy, true);
                                    @endphp
                                    @if (is_array($passport_copy))
                                        <strong>Text:</strong> {{ $passport_copy['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($passport_copy['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- White Background Photo -->
                            <tr>
                                <td class="fw-bold text-dark">White Background Photo</td>
                                <td>
                                    @php
                                        $white_background_photo = json_decode($visaapplication->white_background_photo, true);
                                    @endphp
                                    @if (is_array($white_background_photo))
                                        <strong>Text:</strong> {{ $white_background_photo['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($white_background_photo['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- Offer Letter -->
                            <tr>
                                <td class="fw-bold text-dark">Offer Letter</td>
                                <td>
                                    @php
                                        $offer_letter = json_decode($visaapplication->offer_letter, true);
                                    @endphp
                                    @if (is_array($offer_letter))
                                        <strong>Text:</strong> {{ $offer_letter['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($offer_letter['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Visa Cancellation Copy -->
                            <tr>
                                <td class="fw-bold text-dark">Visa Cancellation Copy</td>
                                <td>
                                    @php
                                        $visa_cancellation_copy = json_decode($visaapplication->visa_cancellation_copy, true);
                                    @endphp
                                    @if (is_array($visa_cancellation_copy))
                                        <strong>Text:</strong> {{ $visa_cancellation_copy['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($visa_cancellation_copy['files'] ?? [] as $file)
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
                                    <form method="POST" action="{{ route('employee.visaapplication.updatestatus', $visaapplication->id) }}">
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
                                            @if(auth()->guard('employee')->user()->can('Edit Visa Application'))
                                            <button type="submit" class="btn btn-primary">Update</button>
                                            @endif
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Certificate Upload</td>
                                <td>
                                    <form method="POST" action="{{ route('employee.visaapplication.uploadcertificate', $visaapplication->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-2">
                                        <input type="file" name="certificate_upload[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.csv,.doc,.docx,.txt">
                                        </div>
                                        @if(auth()->guard('employee')->user()->can('Edit Visa Application'))
                                        <button type="submit" class="btn btn-success">Upload</button>
                                        @endif
                                    </form>
                            
                                    @php
                                        $certFiles = json_decode($visaapplication->certificate_upload, true) ?? [];
                                    @endphp
                            
                                    @if(count($certFiles))
                                        <div class="mt-3">
                                            @foreach ($certFiles as $file)
                                                <div class="d-flex justify-content-between align-items-center bg-light p-2 mb-1 rounded">
                                                    <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a>
                                                    @if(auth()->guard('employee')->user()->can('Delete Visa Application'))
                                                    <form method="POST" action="{{ route('employee.visaapplication.certificate.delete', $visaapplication->id) }}" class="ms-3">
                                                        @csrf
                                                        @method('DELETE')
                                                        <input type="hidden" name="file" value="{{ $file }}">
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this file?')">Delete</button>
                                                    </form>
                                                    @endif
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

@include('layouts.employee.footer')



<style>
    .table td {
        vertical-align: middle;
        padding: 12px 8px;
    }
    .fw-bold {
        font-weight: bold;
    }
</style>
