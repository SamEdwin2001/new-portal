@include('layouts.employee.header')

<div class="row">
    <div class="col-xl-12">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">Business Setup UAE Resident Details</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <tbody>
                            <!-- Passport Copy -->
                            <tr>
                                <td class="fw-bold text-dark">Passport Copy</td>
                                <td>
                                    @php
                                        $passport_copy = json_decode($businesssetupuaeresident->passport_copy, true);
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
                                        $white_background_photo = json_decode($businesssetupuaeresident->white_background_photo, true);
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
                            
                            <!-- EID -->
                            <tr>
                                <td class="fw-bold text-dark">EID</td>
                                <td>
                                    @php
                                        $eid = json_decode($businesssetupuaeresident->eid, true);
                                    @endphp
                                    @if (is_array($eid))
                                        <strong>Text:</strong> {{ $eid['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($eid['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Visa Copy -->
                            <tr>
                                <td class="fw-bold text-dark">Visa</td>
                                <td>
                                    @php
                                        $visa_copy = json_decode($businesssetupuaeresident->visa, true);
                                    @endphp
                                    @if (is_array($visa_copy))
                                        <strong>Text:</strong> {{ $visa_copy['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($visa_copy['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Mobile Number -->
                            <tr>
                                <td class="fw-bold text-dark">Mobile Number</td>
                                <td>
                                    @php
                                        $mobile_number = json_decode($businesssetupuaeresident->mobile_number, true);
                                    @endphp
                                    @if (is_array($mobile_number))
                                        <strong>Text:</strong> {{ $mobile_number['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($mobile_number['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Email -->
                            <tr>
                                <td class="fw-bold text-dark">Email</td>
                                <td>
                                    @php
                                        $email = json_decode($businesssetupuaeresident->email, true);
                                    @endphp
                                    @if (is_array($email))
                                        <strong>Text:</strong> {{ $email['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($email['files'] ?? [] as $file)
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
                                    <form method="POST" action="{{ route('employee.businesssetupuaeresident.updatestatus', $businesssetupuaeresident->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group w-50">
                                            <select name="status" class="form-select">
                                                <option value="">Select Status</option>
                                                <option value="Document Collected" {{ $businesssetupuaeresident->status == 'Document Collected' ? 'selected' : '' }}>Document Collected</option>
                                                <option value="Processing" {{ $businesssetupuaeresident->status == 'Processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="Submitted to FTA" {{ $businesssetupuaeresident->status == 'Submitted to FTA' ? 'selected' : '' }}>Submitted to FTA</option>
                                                <option value="Waiting for FTA" {{ $businesssetupuaeresident->status == 'Waiting for FTA' ? 'selected' : '' }}>Waiting for FTA</option>
                                                <option value="FTA Approved" {{ $businesssetupuaeresident->status == 'FTA Approved' ? 'selected' : '' }}>FTA Approved</option>
                                            </select>
                                            @if(auth()->guard('employee')->user()->can('Edit Business Setup Uae Resident'))
                                            <button type="submit" class="btn btn-primary">Update</button>
                                            @endif
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Certificate Upload</td>
                                <td>
                                    <form method="POST" action="{{ route('employee.businesssetupuaeresident.uploadcertificate', $businesssetupuaeresident->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-2">
                                        <input type="file" name="certificate_upload[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.csv,.doc,.docx,.txt">
                                        </div>
                                        @if(auth()->guard('employee')->user()->can('Edit Business Setup Uae Resident'))
                                        <button type="submit" class="btn btn-success">Upload</button>
                                        @endif
                                    </form>
                            
                                    @php
                                        $certFiles = json_decode($businesssetupuaeresident->certificate_upload, true) ?? [];
                                    @endphp
                            
                                    @if(count($certFiles))
                                        <div class="mt-3">
                                            @foreach ($certFiles as $file)
                                                <div class="d-flex justify-content-between align-items-center bg-light p-2 mb-1 rounded">
                                                    <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a>
                                                    @if(auth()->guard('employee')->user()->can('Delete Business Setup Uae Resident'))
                                                    <form method="POST" action="{{ route('employee.businesssetupuaeresident.certificate.delete', $businesssetupuaeresident->id) }}" class="ms-3">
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
