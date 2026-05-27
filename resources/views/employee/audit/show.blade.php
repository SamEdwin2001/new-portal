@include('layouts.employee.header')

<div class="row">
    <div class="col-xl-12">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">Audit</h4>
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
                                        $tradelicense = json_decode($audit->trade_license, true);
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
                                        $moa = json_decode($audit->moa, true);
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

                            <!-- Legal Expense Invoices -->
                            <tr>
                                <td class="fw-bold text-dark">legal_expense_invoice</td>
                                <td>
                                    @php
                                        $legalexpense = json_decode($audit->legal_expense_invoice, true);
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

                            <!-- Passport -->
                            <tr>
                                <td class="fw-bold text-dark">Passport</td>
                                <td>
                                    @php
                                        $passport = json_decode($audit->passport, true);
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

                            <!-- Visa -->
                            <tr>
                                <td class="fw-bold text-dark">Visa</td>
                                <td>
                                    @php
                                        $visa = json_decode($audit->visa, true);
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
                            
                            <!-- Emirates ID -->
                            <tr>
                                <td class="fw-bold text-dark">Emirates ID</td>
                                <td>
                                    @php
                                        $emirates = json_decode($audit->emirates_id, true);
                                    @endphp
                                    @if (is_array($emirates))
                                        <strong>Text:</strong> {{ $emirates['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($emirates['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Inventory Details -->
                            <tr>
                                <td class="fw-bold text-dark">Inventory Details</td>
                                <td>
                                    @php
                                        $inventory_details = json_decode($audit->inventory_details, true);
                                    @endphp
                                    @if (is_array($inventory_details))
                                        <strong>Text:</strong> {{ $inventory_details['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($inventory_details['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Respective Agreements -->
                            <tr>
                                <td class="fw-bold text-dark">Respective Agreements</td>
                                <td>
                                    @php
                                        $respectiveagreements = json_decode($audit->share_respective_agreements, true);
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
                            
                            <!-- Loan Repayment Schedule -->
                            <tr>
                                <td class="fw-bold text-dark">Loan Repayment Schedule</td>
                                <td>
                                    @php
                                        $LoanRepaymentSchedule = json_decode($audit->share_loan_repayment_schedule, true);
                                    @endphp
                                    @if (is_array($LoanRepaymentSchedule))
                                        <strong>Text:</strong> {{ $LoanRepaymentSchedule['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($LoanRepaymentSchedule['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- Trade Receivable -->
                            <tr>
                                <td class="fw-bold text-dark">Trade Receivable</td>
                                <td>
                                    @php
                                        $TradeReceivable = json_decode($audit->trade_receivable, true);
                                    @endphp
                                    @if (is_array($TradeReceivable))
                                        <strong>Text:</strong> {{ $TradeReceivable['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($TradeReceivable['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- Trade Payable -->
                            <tr>
                                <td class="fw-bold text-dark">Trade Payable</td>
                                <td>
                                    @php
                                        $TradePayable = json_decode($audit->trade_payable, true);
                                    @endphp
                                    @if (is_array($TradePayable))
                                        <strong>Text:</strong> {{ $TradePayable['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($TradePayable['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- Share Desposit Statement -->
                            <tr>
                                <td class="fw-bold text-dark">Share Desposit Statement</td>
                                <td>
                                    @php
                                        $DespositStatement = json_decode($audit->share_desposit_statement, true);
                                    @endphp
                                    @if (is_array($DespositStatement))
                                        <strong>Text:</strong> {{ $DespositStatement['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($DespositStatement['files'] ?? [] as $file)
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
                                        $BankStatement = json_decode($audit->bank_statement, true);
                                    @endphp
                                    @if (is_array($BankStatement))
                                        <strong>Text:</strong> {{ $BankStatement['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($BankStatement['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- Related Party Documents -->
                            <tr>
                                <td class="fw-bold text-dark">Related Party Documents</td>
                                <td>
                                    @php
                                        $RelatedPartyDocuments = json_decode($audit->related_party_documents, true);
                                    @endphp
                                    @if (is_array($RelatedPartyDocuments))
                                        <strong>Text:</strong> {{ $RelatedPartyDocuments['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($RelatedPartyDocuments['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- FTA Login Credentials -->
                            <tr>
                                <td class="fw-bold text-dark">FTA Login Credentials</td>
                                <td>
                                    @php
                                        $ftaLoginCredentials = json_decode($audit->fta_login_credentials, true);
                                    @endphp
                                    @if (is_array($ftaLoginCredentials))
                                        <strong>Text:</strong> {{ $ftaLoginCredentials['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($ftaLoginCredentials['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- Fixed Assets -->
                            <tr>
                                <td class="fw-bold text-dark">Fixed Assets</td>
                                <td>
                                    @php
                                        $fixedassets = json_decode($audit->fixed_assets, true);
                                    @endphp
                                    @if (is_array($fixedassets))
                                        <strong>Text:</strong> {{ $fixedassets['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($fixedassets['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- Share Audit Report -->
                            <tr>
                                <td class="fw-bold text-dark">Share Audit Report</td>
                                <td>
                                    @php
                                        $shareAuditReport = json_decode($audit->share_audit_report, true);
                                    @endphp
                                    @if (is_array($shareAuditReport))
                                        <strong>Text:</strong> {{ $shareAuditReport['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($shareAuditReport['files'] ?? [] as $file)
                                            <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a><br>
                                        @endforeach
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <!-- Share Draft Balance Sheet -->
                            <tr>
                                <td class="fw-bold text-dark">Share Draft Balance Sheet</td>
                                <td>
                                    @php
                                        $shareDraftBalanceSheet = json_decode($audit->share_draft_balance_sheet, true);
                                    @endphp
                                    @if (is_array($shareDraftBalanceSheet))
                                        <strong>Text:</strong> {{ $shareDraftBalanceSheet['text'] ?? 'N/A' }} <br>
                                        <strong>Files:</strong>
                                        @foreach ($shareDraftBalanceSheet['files'] ?? [] as $file)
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
                                    <form method="POST" action="{{ route('employee.audit.updatestatus', $audit->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group w-50">
                                            <select name="status" class="form-select">
                                                <option value="">Select Status</option>
                                                <option value="Document Collected" {{ $audit->status == 'Document Collected' ? 'selected' : '' }}>Document Collected</option>
                                                <option value="Processing" {{ $audit->status == 'Processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="Submitted to FTA" {{ $audit->status == 'Submitted to FTA' ? 'selected' : '' }}>Submitted to FTA</option>
                                                <option value="Waiting for FTA" {{ $audit->status == 'Waiting for FTA' ? 'selected' : '' }}>Waiting for FTA</option>
                                                <option value="FTA Approved" {{ $audit->status == 'FTA Approved' ? 'selected' : '' }}>FTA Approved</option>
                                            </select>
                                            @if(auth()->guard('employee')->user()->can('Edit Audit'))
                                            <button type="submit" class="btn btn-primary">Update</button>
                                            @endif
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            
                            <tr>
                                <td class="fw-bold text-dark">Certificate Upload</td>
                                <td>
                                    <form method="POST" action="{{ route('employee.audit.uploadcertificate', $audit->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-2">
                                        <input type="file" name="certificate_upload[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.csv,.doc,.docx,.txt">
                                        </div>
                                        @if(auth()->guard('employee')->user()->can('Edit Audit'))
                                        <button type="submit" class="btn btn-success">Upload</button>
                                        @endif
                                    </form>
                            
                                    @php
                                        $certFiles = json_decode($audit->certificate_upload, true) ?? [];
                                    @endphp
                            
                                    @if(count($certFiles))
                                        <div class="mt-3">
                                            @foreach ($certFiles as $file)
                                                <div class="d-flex justify-content-between align-items-center bg-light p-2 mb-1 rounded">
                                                    <a href="{{ asset('storage/app/public/' . $file) }}" target="_blank">{{ basename($file) }}</a>
                                                    @if(auth()->guard('employee')->user()->can('Delete Audit'))
                                                    <form method="POST" action="{{ route('employee.audit.certificate.delete', $audit->id) }}" class="ms-3">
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
