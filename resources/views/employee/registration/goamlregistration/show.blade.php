@include('layouts.employee.header')

<div class="row"  style="margin:15px">
    <div class="col-xl-12">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">GoAml Registration Details</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <tbody>
                            <!-- Trade License -->
                            <tr>
                                <td class="fw-bold text-dark">Trade License</td>
                                <td>
                                    @php
                                        $tradeLicense = json_decode($goamlregistration->trade_license, true);
                                    @endphp
                                    @if (is_array($tradeLicense))
                                        <strong>Text:</strong> {{ $tradeLicense['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($tradeLicense['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- MOA -->
                            <tr>
                                <td class="fw-bold text-dark">MOA</td>
                                <td>
                                    @php
                                        $moa = json_decode($goamlregistration->moa, true);
                                    @endphp
                                    @if (is_array($moa))
                                        <strong>Text:</strong> {{ $moa['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($moa['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Passport -->
                            <tr>
                                <td class="fw-bold text-dark">Passport</td>
                                <td>
                                    @php
                                        $passport = json_decode($goamlregistration->passport, true);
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

                            <!-- EID -->
                            <tr>
                                <td class="fw-bold text-dark">EID</td>
                                <td>
                                    @php
                                        $eid = json_decode($goamlregistration->eid, true);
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

                            <!-- Visa -->
                            <tr>
                                <td class="fw-bold text-dark">Visa</td>
                                <td>
                                    @php
                                        $visa = json_decode($goamlregistration->visa, true);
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
                            
                            <!-- Mobile Number -->
                            <tr>
                                <td class="fw-bold text-dark">Mobile Number</td>
                                <td>
                                    @php
                                        $mobile_no = json_decode($goamlregistration->mobile_no, true);
                                    @endphp
                                    @if (is_array($mobile_no))
                                        <strong>Text:</strong> {{ $mobile_no['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($mobile_no['files'] ?? [] as $file)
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
                                        $email = json_decode($goamlregistration->email, true);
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
                            
                            <!-- Representative Doc -->
                            <tr>
                                <td class="fw-bold text-dark">Representative Doc</td>
                                <td>
                                    @php
                                        $representative_doc = json_decode($goamlregistration->representative_doc, true);
                                    @endphp
                                    @if (is_array($representative_doc))
                                        <strong>Text:</strong> {{ $representative_doc['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($representative_doc['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- BIC -->
                            <tr>
                                <td class="fw-bold text-dark">BIC</td>
                                <td>
                                    @php
                                        $bic = json_decode($goamlregistration->bic, true);
                                    @endphp
                                    @if (is_array($bic))
                                        <strong>Text:</strong> {{ $bic['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($bic['files'] ?? [] as $file)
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
                                    <form method="POST" action="{{ route('employee.goamlregistration.updatestatus', $goamlregistration->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group w-50">
                                            <select name="status" class="form-select">
                                                <option value="">Select Status</option>
                                                <option value="Document Collected" {{ $goamlregistration->status == 'Document Collected' ? 'selected' : '' }}>Document Collected</option>
                                                <option value="Processing" {{ $goamlregistration->status == 'Processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="Submitted to FTA" {{ $goamlregistration->status == 'Submitted to FTA' ? 'selected' : '' }}>Submitted to FTA</option>
                                                <option value="Waiting for FTA" {{ $goamlregistration->status == 'Waiting for FTA' ? 'selected' : '' }}>Waiting for FTA</option>
                                                <option value="FTA Approved" {{ $goamlregistration->status == 'FTA Approved' ? 'selected' : '' }}>FTA Approved</option>
                                            </select>
                                            @if(auth()->guard('employee')->user()->can('Edit Goaml Registration'))
                                            <button type="submit" class="btn btn-primary">Update</button>
                                            @endif
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Certificate Upload</td>
                                <td>
                                    <form method="POST" action="{{ route('employee.goamlregistration.uploadcertificate', $goamlregistration->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-2">
                                        <input type="file" name="certificate_upload[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.csv,.doc,.docx,.txt">
                                        </div>
                                        @if(auth()->guard('employee')->user()->can('Edit Goaml Registration'))
                                        <button type="submit" class="btn btn-success">Upload</button>
                                        @endif
                                    </form>
                            
                                    @php
                                        $certFiles = json_decode($goamlregistration->certificate_upload, true) ?? [];
                                    @endphp
                            
                                    @if(count($certFiles))
                                        <div class="mt-3">
                                            @foreach ($certFiles as $file)
                                                <div class="d-flex justify-content-between align-items-center bg-light p-2 mb-1 rounded">
                                                    <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a>
                                                    @if(auth()->guard('employee')->user()->can('Delete Goaml Registration'))
                                                    <form method="POST" action="{{ route('employee.goamlregistration.certificate.delete', $goamlregistration->id) }}" class="ms-3">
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
