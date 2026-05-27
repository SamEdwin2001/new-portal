@include('layouts.employee.header')

<div class="row"  style="margin:15px">
    <div class="col-xl-12">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">CT Filing Books</h4>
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
                                    $tradelicense = json_decode($ctfiling->trade_license, true);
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
                                    $moa = json_decode($ctfiling->moa, true);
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
                                        $aoa = json_decode($ctfiling->aoa, true);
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
                                        $eid = json_decode($ctfiling->eid, true);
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
                                        $bank_ac_number = json_decode($ctfiling->bank_ac_number, true);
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
                                        $sales_purchases = json_decode($ctfiling->sales_purchases, true);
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
                                        $login_creadentials = json_decode($ctfiling->login_creadentials, true);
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

                             <!-- Audited BS -->
                            <tr>
                                <td class="fw-bold text-dark">Audited BS</td>
                                <td>
                                    @php
                                        $audited_bs = json_decode($ctfiling->audited_bs, true);
                                    @endphp
                                    @if (is_array($audited_bs))
                                        <strong>Text:</strong> {{ $audited_bs['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($audited_bs['files'] ?? [] as $file)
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
                                        action="{{ route('employee.ctfiling.updatestatus', $ctfiling->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group w-50">
                                            <select name="status" class="form-select">
                                                <option value="">Select Status</option>
                                                <option value="Document Collected"
                                                    {{ $ctfiling->status == 'Document Collected' ? 'selected' : '' }}>
                                                    Document Collected</option>
                                                <option value="Processing"
                                                    {{ $ctfiling->status == 'Processing' ? 'selected' : '' }}>Processing
                                                </option>
                                                <option value="Submitted to FTA"
                                                    {{ $ctfiling->status == 'Submitted to FTA' ? 'selected' : '' }}>
                                                    Submitted to FTA</option>
                                                <option value="Waiting for FTA"
                                                    {{ $ctfiling->status == 'Waiting for FTA' ? 'selected' : '' }}>
                                                    Waiting for FTA</option>
                                                <option value="FTA Approved"
                                                    {{ $ctfiling->status == 'FTA Approved' ? 'selected' : '' }}>FTA
                                                    Approved</option>
                                            </select>
                                            @if(auth()->guard('employee')->user()->can('Edit Book Keeping CT Filing'))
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
                                        action="{{ route('employee.ctfiling.uploadcertificate', $ctfiling->id) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-2">
                                            <input type="file" name="certificate_upload[]" class="form-control" multiple
                                                accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.csv,.doc,.docx,.txt">
                                        </div>
                                        @if(auth()->guard('employee')->user()->can('Edit Book Keeping CT Filing'))
                                        <button type="submit" class="btn btn-success">Upload</button>
                                        @endif
                                    </form>

                                    @php
                                    $certFiles = json_decode($ctfiling->certificate_upload, true) ?? [];
                                    @endphp

                                    @if(count($certFiles))
                                    <div class="mt-3">
                                        @foreach ($certFiles as $file)
                                        <div
                                            class="d-flex justify-content-between align-items-center bg-light p-2 mb-1 rounded">
                                            <a href="{{ asset('storage/app/public/' . $file) }}"
                                                target="_blank">{{ basename($file) }}</a>
                                            @if(auth()->guard('employee')->user()->can('Delete Book Keeping CT Filing'))
                                            <form method="POST"
                                                action="{{ route('employee.ctfiling.certificate.delete', $ctfiling->id) }}"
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