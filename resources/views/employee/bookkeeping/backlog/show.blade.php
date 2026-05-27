@include('layouts.employee.header')

<div class="row"  style="margin:15px">
    <div class="col-xl-12">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">Backlog</h4>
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
                                        $tradelicense = json_decode($backlog->trade_license, true);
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
                            
                            <!-- MOA -->
                            <tr>
                                <td class="fw-bold text-dark">MOA</td>
                                <td>
                                    @php
                                        $moa = json_decode($backlog->moa, true);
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

                            <!-- Emirates ID -->
                            <tr>
                                <td class="fw-bold text-dark">Emirates ID</td>
                                <td>
                                    @php
                                        $legalexpense = json_decode($backlog->emirates_id, true);
                                    @endphp
                                    @if (is_array($legalexpense))
                                        <strong>Text:</strong> {{ $legalexpense['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($legalexpense['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Visa Copy -->
                            <tr>
                                <td class="fw-bold text-dark">Visa Copy</td>
                                <td>
                                    @php
                                        $passport = json_decode($backlog->visa_copy, true);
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

                            <!-- Sales Invoice Details -->
                            <tr>
                                <td class="fw-bold text-dark">Sales Invoice Details</td>
                                <td>
                                    @php
                                        $sales_invoices = json_decode($backlog->sales_invoices, true);
                                    @endphp
                                    @if (is_array($sales_invoices))
                                        <strong>Text:</strong> {{ $sales_invoices['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($sales_invoices['files'] ?? [] as $file)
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
                                        $bank_ac_number = json_decode($backlog->bank_ac_number, true);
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

                            
                             <!-- Sales, Purchases & Expenses -->
                            <tr>
                                <td class="fw-bold text-dark">Sales, Purchases & Expenses Details</td>
                                <td>
                                    @php
                                        $respectiveagreements = json_decode($backlog->sales_purchases, true);
                                    @endphp
                                    @if (is_array($respectiveagreements))
                                        <strong>Text:</strong> {{ $respectiveagreements['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($respectiveagreements['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                             <!-- Previous VAT submission, -->
                            <tr>
                                <td class="fw-bold text-dark">Previous VAT submission,</td>
                                <td>
                                    @php
                                        $respectiveagreements = json_decode($backlog->privious_vat_submission, true);
                                    @endphp
                                    @if (is_array($respectiveagreements))
                                        <strong>Text:</strong> {{ $respectiveagreements['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($respectiveagreements['files'] ?? [] as $file)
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
                                    <form method="POST" action="{{ route('employee.backlog.updatestatus', $backlog->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group w-50">
                                            <select name="status" class="form-select">
                                                <option value="">Select Status</option>
                                                <option value="Document Collected" {{ $backlog->status == 'Document Collected' ? 'selected' : '' }}>Document Collected</option>
                                                <option value="Processing" {{ $backlog->status == 'Processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="Submitted to FTA" {{ $backlog->status == 'Submitted to FTA' ? 'selected' : '' }}>Submitted to FTA</option>
                                                <option value="Waiting for FTA" {{ $backlog->status == 'Waiting for FTA' ? 'selected' : '' }}>Waiting for FTA</option>
                                                <option value="FTA Approved" {{ $backlog->status == 'FTA Approved' ? 'selected' : '' }}>FTA Approved</option>
                                            </select>
                                            @if(auth()->guard('employee')->user()->can('Edit Book Keeping Backlog'))
                                            <button type="submit" class="btn btn-primary">Update</button>
                                            @endif
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Certificate Upload</td>
                                <td>
                                    <form method="POST" action="{{ route('employee.backlog.uploadcertificate', $backlog->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-2">
                                        <input type="file" name="certificate_upload[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.csv,.doc,.docx,.txt">
                                        </div>
                                        @if(auth()->guard('employee')->user()->can('Edit Book Keeping Backlog'))
                                        <button type="submit" class="btn btn-success">Upload</button>
                                        @endif
                                    </form>
                            
                                    @php
                                        $certFiles = json_decode($backlog->certificate_upload, true) ?? [];
                                    @endphp
                            
                                    @if(count($certFiles))
                                        <div class="mt-3">
                                            @foreach ($certFiles as $file)
                                                <div class="d-flex justify-content-between align-items-center bg-light p-2 mb-1 rounded">
                                                    <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a>
                                                    @if(auth()->guard('employee')->user()->can('Delete Book Keeping Backlog'))
                                                    <form method="POST" action="{{ route('employee.backlog.certificate.delete', $backlog->id) }}" class="ms-3">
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
