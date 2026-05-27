@include('layouts.employee.header')

<div class="row"  style="margin:15px">
    <div class="col-xl-12">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">VAT Filing</h4>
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
                                    $tradelicense = json_decode($vatfiling->trade_license, true);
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
                                    $moa = json_decode($vatfiling->moa, true);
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
                                        $aoa = json_decode($vatfiling->aoa, true);
                                    @endphp
                                    @if (is_array($aoa))
                                        <strong>Text:</strong> {{ $aoa['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($aoa['files'] ?? [] as $file)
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
                                        $eid = json_decode($vatfiling->eid, true);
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

                             <!-- Bank AC Number -->
                            <tr>
                                <td class="fw-bold text-dark">Bank AC Number</td>
                                <td>
                                    @php
                                        $bank_ac_number = json_decode($vatfiling->bank_ac_number, true);
                                    @endphp
                                    @if (is_array($bank_ac_number))
                                        <strong>Text:</strong> {{ $bank_ac_number['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($bank_ac_number['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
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
                                        $sales_purchases = json_decode($vatfiling->sales_purchases, true);
                                    @endphp
                                    @if (is_array($sales_purchases))
                                        <strong>Text:</strong> {{ $sales_purchases['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($sales_purchases['files'] ?? [] as $file)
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
                                        $login_creadentials = json_decode($vatfiling->login_creadentials, true);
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
                                        action="{{ route('employee.vatfiling.updatestatus', $vatfiling->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group w-50">
                                            <select name="status" class="form-select">
                                                <option value="">Select Status</option>
                                                <option value="Document Collected"
                                                    {{ $vatfiling->status == 'Document Collected' ? 'selected' : '' }}>
                                                    Document Collected</option>
                                                <option value="Processing"
                                                    {{ $vatfiling->status == 'Processing' ? 'selected' : '' }}>Processing
                                                </option>
                                                <option value="Submitted to FTA"
                                                    {{ $vatfiling->status == 'Submitted to FTA' ? 'selected' : '' }}>
                                                    Submitted to FTA</option>
                                                <option value="Waiting for FTA"
                                                    {{ $vatfiling->status == 'Waiting for FTA' ? 'selected' : '' }}>
                                                    Waiting for FTA</option>
                                                <option value="FTA Approved"
                                                    {{ $vatfiling->status == 'FTA Approved' ? 'selected' : '' }}>FTA
                                                    Approved</option>
                                            </select>
                                            @if(auth()->guard('employee')->user()->can('Edit Book Keeping VAT Filing'))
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
                                        action="{{ route('employee.vatfiling.uploadcertificate', $vatfiling->id) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-2">
                                            <input type="file" name="certificate_upload[]" class="form-control" multiple
                                                accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.csv,.doc,.docx,.txt">
                                        </div>
                                        @if(auth()->guard('employee')->user()->can('Edit Book Keeping VAT Filing'))
                                        <button type="submit" class="btn btn-success">Upload</button>
                                        @endif
                                    </form>

                                    @php
                                    $certFiles = json_decode($vatfiling->certificate_upload, true) ?? [];
                                    @endphp

                                    @if(count($certFiles))
                                    <div class="mt-3">
                                        @foreach ($certFiles as $file)
                                        <div
                                            class="d-flex justify-content-between align-items-center bg-light p-2 mb-1 rounded">
                                            <a href="{{ asset('storage/app/public/' . $file) }}"
                                                target="_blank">{{ basename($file) }}</a>
                                            @if(auth()->guard('employee')->user()->can('Delete Book Keeping VAT Filing'))
                                            <form method="POST"
                                                action="{{ route('employee.vatfiling.certificate.delete', $vatfiling->id) }}"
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