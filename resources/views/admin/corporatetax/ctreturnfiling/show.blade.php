@include('layouts.admin.header')

<div class="row">
    <div class="col-xl-12">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">Corporate Tax Return Filing Details</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <tbody>

                            <tr>
                                <td class="fw-bold text-dark">CT TRN Certificate</td>
                                <td>
                                    @php
                                        $trncertificate = json_decode($ctreturnfiling->ct_trn_certificate, true);
                                    @endphp
                                    @if (is_array($trncertificate))
                                        <strong>Text:</strong> {{ $trncertificate['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($trncertificate['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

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

                            <!-- Import Invoices -->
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
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td class="fw-bold text-dark">Credit Debit Notes</td>
                                <td>
                                    @php
                                        $CreditDebitNotes = json_decode($ctreturnfiling->credit_debit_notes, true);
                                    @endphp
                                    @if (is_array($CreditDebitNotes))
                                        <strong>Text:</strong> {{ $CreditDebitNotes['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($CreditDebitNotes['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Audit Report or fs</td>
                                <td>
                                    @php
                                        $audit_report = json_decode($ctreturnfiling->audit_report_or_fs, true);
                                    @endphp
                                    @if (is_array($audit_report))
                                        <strong>Text:</strong> {{ $audit_report['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($audit_report['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Trial Balance pl</td>
                                <td>
                                    @php
                                        $trial_balance = json_decode($ctreturnfiling->trial_balance_pl, true);
                                    @endphp
                                    @if (is_array($trial_balance))
                                        <strong>Text:</strong> {{ $trial_balance['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($trial_balance['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Ejari Tenancy Contract</td>
                                <td>
                                    @php
                                        $ejari = json_decode($ctreturnfiling->ejari_tenancy_contract, true);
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
                                <td class="fw-bold text-dark">Employee Contract</td>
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
                            
                            <tr>
                                <td class="fw-bold text-dark">Loan Repayment Schedule</td>
                                <td>
                                    @php
                                        $loan_repayment = json_decode($ctreturnfiling->loan_repayment_schedule, true);
                                    @endphp
                                    @if (is_array($loan_repayment))
                                        <strong>Text:</strong> {{ $loan_repayment['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($loan_repayment['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Related Party Transactions</td>
                                <td>
                                    @php
                                        $related_party = json_decode($ctreturnfiling->related_party_transactions, true);
                                    @endphp
                                    @if (is_array($related_party))
                                        <strong>Text:</strong> {{ $related_party['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($related_party['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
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
                                    <form method="POST" action="{{ route('admin.ctreturnfiling.updatestatus', $ctreturnfiling->id) }}">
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
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Certificate Upload</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.ctreturnfiling.uploadcertificate', $ctreturnfiling->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-2">
                                        <input type="file" name="certificate_upload[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.csv,.doc,.docx,.txt">
                                        </div>
                                        <button type="submit" class="btn btn-success">Upload</button>
                                    </form>
                            
                                    @php
                                        $certFiles = json_decode($ctreturnfiling->certificate_upload, true) ?? [];
                                    @endphp
                            
                                    @if(count($certFiles))
                                        <div class="mt-3">
                                            @foreach ($certFiles as $file)
                                                <div class="d-flex justify-content-between align-items-center bg-light p-2 mb-1 rounded">
                                                    <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a>
                                                    <form method="POST" action="{{ route('admin.ctreturnfiling.certificate.delete', $ctreturnfiling->id) }}" class="ms-3">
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
