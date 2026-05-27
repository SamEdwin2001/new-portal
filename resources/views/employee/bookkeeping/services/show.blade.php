@include('layouts.employee.header')

<div class="row"  style="margin:15px">
    <div class="col-xl-12">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">Services</h4>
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
                                    $tradelicense = json_decode($services->trade_license, true);
                                    @endphp
                                    @if (is_array($tradelicense))
                                    <strong>Text:</strong> {{ $tradelicense['text'] ?? 'N/A' }} <br>
                                    <strong>Files:</strong>
                                    @foreach ($tradelicense['files'] ?? [] as $file)
                                    <a href="{{ asset('storage/app/public/' . $file) }}"
                                        target="_blank">{{ basename($file) }}</a><br>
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
                                    $moa = json_decode($services->moa, true);
                                    @endphp
                                    @if (is_array($moa))
                                    <strong>Text:</strong> {{ $moa['text'] ?? 'N/A' }} <br>
                                    <strong>Files:</strong>
                                    @foreach ($moa['files'] ?? [] as $file)
                                    <a href="{{ asset('storage/app/public/' . $file) }}"
                                        target="_blank">{{ basename($file) }}</a><br>
                                    @endforeach
                                    @else
                                    <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- AOA -->
                            <tr>
                                <td class="fw-bold text-dark">AOA</td>
                                <td>
                                    @php
                                    $aoa = json_decode($services->aoa, true);
                                    @endphp
                                    @if (is_array($aoa))
                                    <strong>Text:</strong> {{ $aoa['text'] ?? 'N/A' }} <br>
                                    <strong>Files:</strong>
                                    @foreach ($aoa['files'] ?? [] as $file)
                                    <a href="{{ asset('storage/app/public/' . $file) }}"
                                        target="_blank">{{ basename($file) }}</a><br>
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
                                    $eid = json_decode($services->eid, true);
                                    @endphp
                                    @if (is_array($eid))
                                    <strong>Text:</strong> {{ $eid['text'] ?? 'N/A' }} <br>
                                    <strong>Files:</strong>
                                    @foreach ($eid['files'] ?? [] as $file)
                                    <a href="{{ asset('storage/app/public/' . $file) }}"
                                        target="_blank">{{ basename($file) }}</a><br>
                                    @endforeach
                                    @else
                                    <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Upfront Payment -->
                            <tr>
                                <td class="fw-bold text-dark">Upfront Payment</td>
                                <td>
                                    @php
                                    $upfront_payment = json_decode($services->upfront_payment, true);
                                    @endphp
                                    @if (is_array($upfront_payment))
                                    <strong>Text:</strong> {{ $upfront_payment['text'] ?? 'N/A' }} <br>
                                    <strong>Files:</strong>
                                    @foreach ($upfront_payment['files'] ?? [] as $file)
                                    <a href="{{ asset('storage/app/public/' . $file) }}"
                                        target="_blank">{{ basename($file) }}</a><br>
                                    @endforeach
                                    @else
                                    <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Login Credetials -->
                            <tr>
                                <td class="fw-bold text-dark">Login Credetials</td>
                                <td>
                                    @php
                                    $login_credentials = json_decode($services->login_credentials, true);
                                    @endphp
                                    @if (is_array($login_credentials))
                                    <strong>Text:</strong> {{ $login_credentials['text'] ?? 'N/A' }} <br>
                                    <strong>Files:</strong>
                                    @foreach ($login_credentials['files'] ?? [] as $file)
                                    <a href="{{ asset('storage/app/public/' . $file) }}"
                                        target="_blank">{{ basename($file) }}</a><br>
                                    @endforeach
                                    @else
                                    <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Bank AC Number -->
                            <tr>
                                <td class="fw-bold text-dark">Bank AC Number</td>
                                <td>
                                    @php
                                    $bank_ac_number = json_decode($services->bank_ac_number, true);
                                    @endphp
                                    @if (is_array($bank_ac_number))
                                    <strong>Text:</strong> {{ $bank_ac_number['text'] ?? 'N/A' }} <br>
                                    <strong>Files:</strong>
                                    @foreach ($bank_ac_number['files'] ?? [] as $file)
                                    <a href="{{ asset('storage/app/public/' . $file) }}"
                                        target="_blank">{{ basename($file) }}</a><br>
                                    @endforeach
                                    @else
                                    <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Sales Purchases -->
                            <tr>
                                <td class="fw-bold text-dark">Sales Purchases</td>
                                <td>
                                    @php
                                    $sales_purchases = json_decode($services->sales_purchases, true);
                                    @endphp
                                    @if (is_array($sales_purchases))
                                    <strong>Text:</strong> {{ $sales_purchases['text'] ?? 'N/A' }} <br>
                                    <strong>Files:</strong>
                                    @foreach ($sales_purchases['files'] ?? [] as $file)
                                    <a href="{{ asset('storage/app/public/' . $file) }}"
                                        target="_blank">{{ basename($file) }}</a><br>
                                    @endforeach
                                    @else
                                    <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                             <!-- Salary-Labouar  -->
                            <tr>
                                <td class="fw-bold text-dark">Salary-Labouar</td>
                                <td>
                                    @php
                                        $salary_labour = json_decode($services->salary_labour, true);
                                    @endphp
                                    @if (is_array($salary_labour))
                                        <strong>Text:</strong> {{ $salary_labour['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($salary_labour['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                             <!-- Rent Ejari -->
                            <tr>
                                <td class="fw-bold text-dark">Rent Ejari</td>
                                <td>
                                    @php
                                        $rent_ejari = json_decode($services->rent_ejari, true);
                                    @endphp
                                    @if (is_array($rent_ejari))
                                        <strong>Text:</strong> {{ $rent_ejari['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($rent_ejari['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                             <!-- Login Credentials -->
                            <tr>
                                <td class="fw-bold text-dark">Login Credentials</td>
                                <td>
                                    @php
                                        $login_creadentials = json_decode($services->login_creadentials, true);
                                    @endphp
                                    @if (is_array($login_creadentials))
                                        <strong>Text:</strong> {{ $login_creadentials['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($login_creadentials['files'] ?? [] as $file)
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
                                    <form method="POST"
                                        action="{{ route('employee.services.updatestatus', $services->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group w-50">
                                            <select name="status" class="form-select">
                                                <option value="">Select Status</option>
                                                <option value="Document Collected"
                                                    {{ $services->status == 'Document Collected' ? 'selected' : '' }}>
                                                    Document Collected</option>
                                                <option value="Processing"
                                                    {{ $services->status == 'Processing' ? 'selected' : '' }}>Processing
                                                </option>
                                                <option value="Submitted to FTA"
                                                    {{ $services->status == 'Submitted to FTA' ? 'selected' : '' }}>
                                                    Submitted to FTA</option>
                                                <option value="Waiting for FTA"
                                                    {{ $services->status == 'Waiting for FTA' ? 'selected' : '' }}>
                                                    Waiting for FTA</option>
                                                <option value="FTA Approved"
                                                    {{ $services->status == 'FTA Approved' ? 'selected' : '' }}>FTA
                                                    Approved</option>
                                            </select>
                                            @if(auth()->guard('employee')->user()->can('Edit Book Keeping Regular'))
                                            <button type="submit" class="btn btn-primary">Update</button>
                                            @endif
                                        </div>
                                    </form>
                                </td>
                            </tr>

                            <tr>
                                <td class="fw-bold text-dark">Certificate Upload</td>
                                <td>
                                    <form method="POST"
                                        action="{{ route('employee.services.uploadcertificate', $services->id) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-2">
                                            <input type="file" name="certificate_upload[]" class="form-control" multiple
                                                accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.csv,.doc,.docx,.txt">
                                        </div>
                                        @if(auth()->guard('employee')->user()->can('Edit Book Keeping Regular'))
                                        <button type="submit" class="btn btn-success">Upload</button>
                                        @endif
                                    </form>

                                    @php
                                    $certFiles = json_decode($services->certificate_upload, true) ?? [];
                                    @endphp

                                    @if(count($certFiles))
                                    <div class="mt-3">
                                        @foreach ($certFiles as $file)
                                        <div
                                            class="d-flex justify-content-between align-items-center bg-light p-2 mb-1 rounded">
                                            <a href="{{ asset('storage/app/public/' . $file) }}"
                                                target="_blank">{{ basename($file) }}</a>
                                            @if(auth()->guard('employee')->user()->can('Delete Book Keeping Regular'))
                                            <form method="POST"
                                                action="{{ route('employee.services.certificate.delete', $services->id) }}"
                                                class="ms-3">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="file" value="{{ $file }}">
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Delete this file?')">Delete</button>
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