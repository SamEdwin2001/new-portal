@include('layouts.employee.header')

<div class="row">
    <div class="col-xl-12">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">Vat Return Filing Details</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <tbody>
                            <!-- Vat TRN Certificate -->
                            <tr>
                                <td class="fw-bold text-dark">VAT TRN Certificate</td>
                                <td>
                                    @php
                                        $vat_trn_certificate = json_decode($vatreturnfiling->vat_trn_certificate, true);
                                    @endphp
                                    @if (is_array($vat_trn_certificate))
                                        <strong>Text:</strong> {{ $vat_trn_certificate['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($vat_trn_certificate['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Sales Invoices -->
                            <tr>
                                <td class="fw-bold text-dark">Sales Invoices</td>
                                <td>
                                    @php
                                        $sales_invoices = json_decode($vatreturnfiling->sales_invoices, true);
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

                            <!-- Purchase Invoices -->
                            <tr>
                                <td class="fw-bold text-dark">Purchase Invoices</td>
                                <td>
                                    @php
                                        $purchase_invoices = json_decode($vatreturnfiling->purchase_invoices, true);
                                    @endphp
                                    @if (is_array($purchase_invoices))
                                        <strong>Text:</strong> {{ $purchase_invoices['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($purchase_invoices['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Bank Statement -->
                            <tr>
                                <td class="fw-bold text-dark">Bank Statement</td>
                                <td>
                                    @php
                                        $bank_statement = json_decode($vatreturnfiling->bank_statement, true);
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

                            <!-- Import Invoices -->
                            <tr>
                                <td class="fw-bold text-dark">Import Invoices</td>
                                <td>
                                    @php
                                        $import_invoices = json_decode($vatreturnfiling->import_invoices, true);
                                    @endphp
                                    @if (is_array($import_invoices))
                                        <strong>Text:</strong> {{ $import_invoices['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($import_invoices['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- FTA Credentials -->
                            <tr>
                                <td class="fw-bold text-dark">FTA Credentials</td>
                                <td>
                                    @php
                                        $fta_credentials = json_decode($vatreturnfiling->fta_credentials, true);
                                    @endphp
                                    @if (is_array($fta_credentials))
                                        <strong>Text:</strong> {{ $fta_credentials['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($fta_credentials['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Accounting Software -->
                            <tr>
                                <td class="fw-bold text-dark">Accounting Software</td>
                                <td>
                                    @php
                                        $accounting_software = json_decode($vatreturnfiling->accounting_software, true);
                                    @endphp
                                    @if (is_array($accounting_software))
                                        <strong>Text:</strong> {{ $accounting_software['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($accounting_software['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Credit Debit Notes -->
                            <tr>
                                <td class="fw-bold text-dark">Credit Debit Notes</td>
                                <td>
                                    @php
                                        $credit_debit_notes = json_decode($vatreturnfiling->credit_debit_notes, true);
                                    @endphp
                                    @if (is_array($credit_debit_notes))
                                        <strong>Text:</strong> {{ $credit_debit_notes['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($credit_debit_notes['files'] ?? [] as $file)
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
                                    <form method="POST" action="{{ route('employee.vatreturnfiling.updatestatus', $vatreturnfiling->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group w-50">
                                            <select name="status" class="form-select">
                                                <option value="">Select Status</option>
                                                <option value="Document Collected" {{ $vatreturnfiling->status == 'Document Collected' ? 'selected' : '' }}>Document Collected</option>
                                                <option value="Processing" {{ $vatreturnfiling->status == 'Processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="Submitted to FTA" {{ $vatreturnfiling->status == 'Submitted to FTA' ? 'selected' : '' }}>Submitted to FTA</option>
                                                <option value="Waiting for FTA" {{ $vatreturnfiling->status == 'Waiting for FTA' ? 'selected' : '' }}>Waiting for FTA</option>
                                                <option value="FTA Approved" {{ $vatreturnfiling->status == 'FTA Approved' ? 'selected' : '' }}>FTA Approved</option>
                                            </select>
                                            @if(auth()->guard('employee')->user()->can('Edit Vat Return Filing'))
                                            <button type="submit" class="btn btn-primary">Update</button>
                                            @endif
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Certificate Upload</td>
                                <td>
                                    <form method="POST" action="{{ route('employee.vatreturnfiling.uploadcertificate', $vatreturnfiling->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-2">
                                        <input type="file" name="certificate_upload[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.csv,.doc,.docx,.txt">
                                        </div>
                                        @if(auth()->guard('employee')->user()->can('Edit Vat Return Filing'))
                                        <button type="submit" class="btn btn-success">Upload</button>
                                        @endif
                                    </form>
                            
                                    @php
                                        $certFiles = json_decode($vatreturnfiling->certificate_upload, true) ?? [];
                                    @endphp
                            
                                    @if(count($certFiles))
                                        <div class="mt-3">
                                            @foreach ($certFiles as $file)
                                                <div class="d-flex justify-content-between align-items-center bg-light p-2 mb-1 rounded">
                                                    <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a>
                                                    @if(auth()->guard('employee')->user()->can('Delete Vat Return Filing'))
                                                    <form method="POST" action="{{ route('employee.vatreturnfiling.certificate.delete', $vatreturnfiling->id) }}" class="ms-3">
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
