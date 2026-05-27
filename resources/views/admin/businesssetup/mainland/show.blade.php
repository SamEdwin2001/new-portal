@include('layouts.admin.header')

<div class="row">
    <div class="col-xl-12">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">Company Bank Account Mainland Details</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <tbody>
                            <!-- VAT TRN Certificate -->
                            <tr>
                                <td class="fw-bold text-dark">Trade License Copy</td>
                                <td>
                                    @php
                                        $tradelicense = json_decode($mainland->trade_license_copy, true);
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
                                <td class="fw-bold text-dark">MOA</td>
                                <td>
                                    @php
                                        $moa = json_decode($mainland->moa, true);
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
                            
                            <tr>
                                <td class="fw-bold text-dark">Passport</td>
                                <td>
                                    @php
                                        $passport = json_decode($mainland->passport, true);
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
                                <td class="fw-bold text-dark">Visa</td>
                                <td>
                                    @php
                                        $visa = json_decode($mainland->visa, true);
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
                                <td class="fw-bold text-dark">Emirates ID</td>
                                <td>
                                    @php
                                        $eid = json_decode($mainland->eid, true);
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
                            
                            <tr>
                                <td class="fw-bold text-dark">Ejari Copy</td>
                                <td>
                                    @php
                                        $ejari = json_decode($mainland->ejari_copy, true);
                                    @endphp
                                    @if (is_array($ejari))
                                        <strong>Text:</strong> {{ $ejari['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($ejari['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Personal Bank Statement</td>
                                <td>
                                    @php
                                        $bank_statement = json_decode($mainland->personal_bank_statement, true);
                                    @endphp
                                    @if (is_array($bank_statement))
                                        <strong>Text:</strong> {{ $bank_statement['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($bank_statement['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td class="fw-bold text-dark">Email</td>
                                <td>
                                    @php
                                        $email = json_decode($mainland->email, true);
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
                                <td class="fw-bold text-dark">UAE Registered Mobile Number</td>
                                <td>
                                    @php
                                        $mobile = json_decode($mainland->uae_registered_mobile_number, true);
                                    @endphp
                                    @if (is_array($mobile))
                                        <strong>Text:</strong> {{ $mobile['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($mobile['files'] ?? [] as $file)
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
                                    <form method="POST" action="{{ route('admin.mainland.updatestatus', $mainland->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group w-50">
                                            <select name="status" class="form-select">
                                                <option value="">Select Status</option>
                                                <option value="Document Collected" {{ $mainland->status == 'Document Collected' ? 'selected' : '' }}>Document Collected</option>
                                                <option value="Processing" {{ $mainland->status == 'Processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="Submitted to FTA" {{ $mainland->status == 'Submitted to FTA' ? 'selected' : '' }}>Submitted to FTA</option>
                                                <option value="Waiting for FTA" {{ $mainland->status == 'Waiting for FTA' ? 'selected' : '' }}>Waiting for FTA</option>
                                                <option value="FTA Approved" {{ $mainland->status == 'FTA Approved' ? 'selected' : '' }}>FTA Approved</option>
                                            </select>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Certificate Upload</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.mainland.uploadcertificate', $mainland->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-2">
                                        <input type="file" name="certificate_upload[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.csv,.doc,.docx,.txt">
                                        </div>
                                        <button type="submit" class="btn btn-success">Upload</button>
                                    </form>
                            
                                    @php
                                        $certFiles = json_decode($mainland->certificate_upload, true) ?? [];
                                    @endphp
                            
                                    @if(count($certFiles))
                                        <div class="mt-3">
                                            @foreach ($certFiles as $file)
                                                <div class="d-flex justify-content-between align-items-center bg-light p-2 mb-1 rounded">
                                                    <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a>
                                                    <form method="POST" action="{{ route('admin.mainland.certificate.delete', $mainland->id) }}" class="ms-3">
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
