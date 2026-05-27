@include('layouts.employee.header')

<div class="row">
    <div class="col-xl-12">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">Coporate Tax Return Filing Details</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <tbody>
                            <!-- CT TRN Certificate -->
                            <tr>
                                <td class="fw-bold text-dark">CT TRN Certificate</td>
                                <td>
                                    @php
                                        $ct_trn_certificate = json_decode($ctreturnfiling->ct_trn_certificate, true);
                                    @endphp
                                    @if (is_array($ct_trn_certificate))
                                        <strong>Text:</strong> {{ $ct_trn_certificate['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($ct_trn_certificate['files'] ?? [] as $file)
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
                                        $sales_invoices = json_decode($ctreturnfiling->sales_invoices, true);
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
                                        $purchase_invoices = json_decode($ctreturnfiling->purchase_invoices, true);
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
                                        $bank_statement = json_decode($ctreturnfiling->bank_statement, true);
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

                            <!-- FTA Credentials -->
                            <tr>
                                <td class="fw-bold text-dark">FTA Credentials</td>
                                <td>
                                    @php
                                        $fta_credentials = json_decode($ctreturnfiling->fta_credentials, true);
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
                                        $accounting_software = json_decode($ctreturnfiling->accounting_software, true);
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
                                        $credit_debit_notes = json_decode($ctreturnfiling->credit_debit_notes, true);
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
                            
                            <!-- Audit Report or FS -->
                            <tr>
                                <td class="fw-bold text-dark">Audit Report or FS</td>
                                <td>
                                    @php
                                        $audit_report_or_fs = json_decode($ctreturnfiling->audit_report_or_fs, true);
                                    @endphp
                                    @if (is_array($audit_report_or_fs))
                                        <strong>Text:</strong> {{ $audit_report_or_fs['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($audit_report_or_fs['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- Trial Balance PL -->
                            <tr>
                                <td class="fw-bold text-dark">Trial Balance PL</td>
                                <td>
                                    @php
                                        $trial_balance_pl = json_decode($ctreturnfiling->trial_balance_pl, true);
                                    @endphp
                                    @if (is_array($trial_balance_pl))
                                        <strong>Text:</strong> {{ $trial_balance_pl['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($trial_balance_pl['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- Ejari Tenancy Contract -->
                            <tr>
                                <td class="fw-bold text-dark">EJARI Tenancy Contract</td>
                                <td>
                                    @php
                                        $ejari_tenancy_contract = json_decode($ctreturnfiling->ejari_tenancy_contract, true);
                                    @endphp
                                    @if (is_array($ejari_tenancy_contract))
                                        <strong>Text:</strong> {{ $ejari_tenancy_contract['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($ejari_tenancy_contract['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- Employee Contracts -->
                            <tr>
                                <td class="fw-bold text-dark">Employee Contracts</td>
                                <td>
                                    @php
                                        $employee_contracts = json_decode($ctreturnfiling->employee_contracts, true);
                                    @endphp
                                    @if (is_array($employee_contracts))
                                        <strong>Text:</strong> {{ $employee_contracts['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($employee_contracts['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- Legal Expenses -->
                            <tr>
                                <td class="fw-bold text-dark">Legal Expenses</td>
                                <td>
                                    @php
                                        $legal_expenses = json_decode($ctreturnfiling->legal_expenses, true);
                                    @endphp
                                    @if (is_array($legal_expenses))
                                        <strong>Text:</strong> {{ $legal_expenses['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($legal_expenses['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- Loan Repayment Schedule -->
                            <tr>
                                <td class="fw-bold text-dark">Loan Repayment Schedule</td>
                                <td>
                                    @php
                                        $loan_repayment_schedule = json_decode($ctreturnfiling->loan_repayment_schedule, true);
                                    @endphp
                                    @if (is_array($loan_repayment_schedule))
                                        <strong>Text:</strong> {{ $loan_repayment_schedule['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($loan_repayment_schedule['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- Related Party Transactions -->
                            <tr>
                                <td class="fw-bold text-dark">Related Party Transactions</td>
                                <td>
                                    @php
                                        $related_party_transactions = json_decode($ctreturnfiling->related_party_transactions, true);
                                    @endphp
                                    @if (is_array($related_party_transactions))
                                        <strong>Text:</strong> {{ $related_party_transactions['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($related_party_transactions['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- LOU -->
                            <tr>
                                <td class="fw-bold text-dark">LOU</td>
                                <td>
                                    @php
                                        $lou = json_decode($ctreturnfiling->lou, true);
                                    @endphp
                                    @if (is_array($lou))
                                        <strong>Text:</strong> {{ $lou['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($lou['files'] ?? [] as $file)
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
                                    <form method="POST" action="{{ route('employee.ctreturnfiling.updatestatus', $ctreturnfiling->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group w-50">
                                            <select name="status" class="form-select">
                                                <option value="">Select Status</option>
                                                <option value="Document Collected" {{ $ctreturnfiling->status == 'Document Collected' ? 'selected' : '' }}>Document Collected</option>
                                                <option value="Processing" {{ $ctreturnfiling->status == 'Processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="Submitted to FTA" {{ $ctreturnfiling->status == 'Submitted to FTA' ? 'selected' : '' }}>Submitted to FTA</option>
                                                <option value="Waiting for FTA" {{ $ctreturnfiling->status == 'Waiting for FTA' ? 'selected' : '' }}>Waiting for FTA</option>
                                                <option value="FTA Approved" {{ $ctreturnfiling->status == 'FTA Approved' ? 'selected' : '' }}>FTA Approved</option>
                                            </select>
                                            @if(auth()->guard('employee')->user()->can('Edit Corporatetax Return Filing'))
                                            <button type="submit" class="btn btn-primary">Update</button>
                                            @endif
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Certificate Upload</td>
                                <td>
                                    <form method="POST" action="{{ route('employee.ctreturnfiling.uploadcertificate', $ctreturnfiling->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-2">
                                        <input type="file" name="certificate_upload[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.csv,.doc,.docx,.txt">
                                        </div>
                                        @if(auth()->guard('employee')->user()->can('Edit Corporatetax Return Filing'))
                                        <button type="submit" class="btn btn-success">Upload</button>
                                        @endif
                                    </form>
                            
                                    @php
                                        $certFiles = json_decode($ctreturnfiling->certificate_upload, true) ?? [];
                                    @endphp
                            
                                    @if(count($certFiles))
                                        <div class="mt-3">
                                            @foreach ($certFiles as $file)
                                                <div class="d-flex justify-content-between align-items-center bg-light p-2 mb-1 rounded">
                                                    <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a>
                                                    @if(auth()->guard('employee')->user()->can('Delete Corporatetax Return Filing'))
                                                    <form method="POST" action="{{ route('employee.ctreturnfiling.certificate.delete', $ctreturnfiling->id) }}" class="ms-3">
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
