@include('layouts.employee.header')

<div class="row"  style="margin:15px">
    <div class="col-xl-12">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">VAT Registration Details</h4>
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
                                        $tradeLicense = json_decode($registration->trade_license, true);
                                    @endphp
                                    @if (is_array($tradeLicense))
                                        <strong>Text:</strong> {{ $tradeLicense['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong><br/>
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
                                        $moa = json_decode($registration->moa, true);
                                    @endphp
                                    @if (is_array($moa))
                                        <strong>Text:</strong> {{ $moa['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong><br/>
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
                                        $passport = json_decode($registration->passport, true);
                                    @endphp
                                    @if (is_array($passport))
                                        <strong>Text:</strong> {{ $passport['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong><br/>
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
                                        $eid = json_decode($registration->eid, true);
                                    @endphp
                                    @if (is_array($eid))
                                        <strong>Text:</strong> {{ $eid['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong><br/>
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
                                        $visa = json_decode($registration->visa, true);
                                    @endphp
                                    @if (is_array($visa))
                                        <strong>Text:</strong> {{ $visa['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong><br/>
                                        @foreach ($visa['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Sales Invoice -->
                            <tr>
                                <td class="fw-bold text-dark">Sales Invoice</td>
                                <td>
                                    @php
                                        $salesInvoice = json_decode($registration->sales_invoice, true);
                                    @endphp
                                    @if (is_array($salesInvoice))
                                        <strong>Text:</strong> {{ $salesInvoice['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong><br/>
                                        @foreach ($salesInvoice['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Bank Account -->
                            <tr>
                                <td class="fw-bold text-dark">Bank Accounts</td>
                                <td>
                                    @php
                                        $bank_ac = json_decode($registration->bank_ac, true);
                                    @endphp
                                    @if (is_array($bank_ac))
                                        <strong>Text:</strong> {{ $bank_ac['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong><br/>
                                        @foreach ($bank_ac['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Bank Name -->
                            <tr>
                                <td class="fw-bold text-dark">Bank Name</td>
                                <td>
                                    @php
                                        $bank_name = json_decode($registration->bank_name, true);
                                    @endphp
                                    @if (is_array($bank_name))
                                        <strong>Text:</strong> {{ $bank_name['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong><br/>
                                        @foreach ($bank_name['files'] ?? [] as $file)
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
                                        $mobile_no = json_decode($registration->mobile_no, true);
                                    @endphp
                                    @if (is_array($mobile_no))
                                        <strong>Text:</strong> {{ $mobile_no['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong><br/>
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
                                        $email = json_decode($registration->email, true);
                                    @endphp
                                    @if (is_array($email))
                                        <strong>Text:</strong> {{ $email['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong><br/>
                                        @foreach ($email['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- IBAN -->
                            <tr>
                                <td class="fw-bold text-dark">IBAN</td>
                                <td>
                                    @php
                                        $iban = json_decode($registration->iban, true);
                                    @endphp
                                    @if (is_array($iban))
                                        <strong>Text:</strong> {{ $iban['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong><br/>
                                        @foreach ($iban['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Office Address -->
                            <tr>
                                <td class="fw-bold text-dark">Office Address</td>
                                <td>
                                    @php
                                        $office_address = json_decode($registration->office_address, true);
                                    @endphp
                                    @if (is_array($office_address))
                                        <strong>Text:</strong> {{ $office_address['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong><br/>
                                        @foreach ($office_address['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Bank Address -->
                            <tr>
                                <td class="fw-bold text-dark">Bank Address</td>
                                <td>
                                    @php
                                        $bankAddress = json_decode($registration->bank_address, true);
                                    @endphp
                                    @if (is_array($bankAddress))
                                        <strong>Text:</strong> {{ $bankAddress['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong><br/>
                                        @foreach ($bankAddress['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <?php
                            /*
                            <!-- Registration Status -->
                            <tr>
                                <td class="fw-bold text-dark">Status</td>
                                <td>
                                    <form method="POST" action="{{ route('employee.vatregistration.updatestatus', $registration->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group w-50">
                                            <select name="status" class="form-select">
                                                <option value="">Select Status</option>
                                                <option value="Document Collected" {{ $registration->status == 'Document Collected' ? 'selected' : '' }}>Document Collected</option>
                                                <option value="Processing" {{ $registration->status == 'Processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="Submitted to FTA" {{ $registration->status == 'Submitted to FTA' ? 'selected' : '' }}>Submitted to FTA</option>
                                                <option value="Waiting for FTA" {{ $registration->status == 'Waiting for FTA' ? 'selected' : '' }}>Waiting for FTA</option>
                                                <option value="FTA Approved" {{ $registration->status == 'FTA Approved' ? 'selected' : '' }}>FTA Approved</option>
                                            </select>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            */
                            ?>
                            
                            <tr>
                                <td class="fw-bold text-dark">Status</td>
                                <td>
                                    <form method="POST" action="{{ route('employee.vatregistration.updatestatus', $registration->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group w-50">
                                            <select name="status" class="form-select">
                                                <option value="">Select Status</option>
                                                <option value="Document Collected" {{ $registration->status == 'Document Collected' ? 'selected' : '' }}>Document Collected</option>
                                                <option value="Processing" {{ $registration->status == 'Processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="Submitted to FTA" {{ $registration->status == 'Submitted to FTA' ? 'selected' : '' }}>Submitted to FTA</option>
                                                <option value="Waiting for FTA" {{ $registration->status == 'Waiting for FTA' ? 'selected' : '' }}>Waiting for FTA</option>
                                                <option value="FTA Approved" {{ $registration->status == 'FTA Approved' ? 'selected' : '' }}>FTA Approved</option>
                                            </select>
                                            @if(auth()->guard('employee')->user()->can('Edit Vat Registration'))
                                            <button type="submit" class="btn btn-primary">Update</button>
                                            @endif
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Certificate Upload</td>
                                <td>
                                    <form method="POST" action="{{ route('employee.vatregistration.uploadcertificate', $registration->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-2">
                                        <input type="file" name="certificate_upload[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.csv,.doc,.docx,.txt">
                                        </div>
                                        @if(auth()->guard('employee')->user()->can('Edit Vat Registration'))
                                           <button type="submit" class="btn btn-success">Upload</button>
                                        @endif
                                    </form>
                            
                                    @php
                                        $certFiles = json_decode($registration->certificate_upload, true) ?? [];
                                    @endphp
                            
                                    @if(count($certFiles))
                                        <div class="mt-3">
                                            @foreach ($certFiles as $file)
                                                <div class="d-flex justify-content-between align-items-center bg-light p-2 mb-1 rounded">
                                                    <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a>
                                                    @if(auth()->guard('employee')->user()->can('Delete Vat Registration'))
                                                    <form method="POST" action="{{ route('employee.vatregistration.certificate.delete', $registration->id) }}" class="ms-3">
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
