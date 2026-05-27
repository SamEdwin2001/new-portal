<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Employee;
use App\Models\Client;
use App\Models\VatRegistration;
use App\Models\CorporateTaxRegistration;
use App\Models\CustomRegistration;
use App\Models\GoAmlRegistration;
use App\Models\VatReturnFiling;
use App\Models\Audit;
use App\Models\CorporateTaxReturnFiling;
use App\Models\BusinessSetupNewToCountry;
use App\Models\BusinessSetupUaeResident;
use App\Models\TradeLicenseRenewal;
use App\Models\CompanyBankAccountMainland;
use App\Models\CompanyBankAccountFreezone;
use App\Models\VisaApplication;
use App\Models\Department;
use App\Models\Designation;
use App\Models\BookKeepingBacklog;
use App\Models\BookKeepingService;
use App\Models\BookKeepingVatfiling;
use App\Models\BookKeepingCtfiling;


use Spatie\Permission\Models\Role;

use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{

    public function __construct()
    {
        
    }
    
    public function index()
    {
        return view('admin.dashboard');
    }
    
    public function employees()
    {
        $employee = Employee::get();
        $clients = Client::pluck('name', 'id')->toArray();
        return view('admin.employee.index', compact('employee','clients'));
    }
    
    public function createEmployee()
    {
        $roles = Role::all();
        $clients = Client::all();
        $departments = Department::all();
        $designations = Designation::all();
        $employees = Employee::orderBy('id','asc')->get();
        
        return view('admin.employee.create', compact('employees','roles','clients','departments','designations'));
    }
    
    public function storeEmployee(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:employees,email',
            'password' => 'required|string|min:6',
            'role' => 'required|exists:roles,name',
        ]);

        $employee = Employee::create([ // store to variable
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'client_id' => $request->client_id ? json_encode($request->client_id) : null,
            'assign_staff' => $request->assign_staff ? json_encode($request->assign_staff) : null,
            'department_id' => $request->department_id,
            'designation_id' => $request->designation_id,
            'accessible_departments' => $request->accessible_departments ? json_encode($request->accessible_departments) : null,
        ]);
    
        $employee->assignRole($request->role); // now this works
        
        return redirect()->route('admin.employees')->with('success', 'Employee created successfully.');
    }
    
    public function editEmployee($id)
    {
        $employee = Employee::findOrFail($id);
        $clients = Client::all();
        $roles = Role::all();
        $departments = Department::all();
        $designations = Designation::all();
        
        $employees = Employee::orderBy('id','asc')->get();
                    
        return view('admin.employee.edit', compact('employee', 'roles', 'clients','departments','designations','employees'));
    }
    
    public function updateEmployee(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
    
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:employees,email,' . $id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|exists:roles,name',
        ]);
    
        $employee->name = $request->name;
        $employee->email = $request->email;
        $employee->client_id = $request->client_id ? json_encode($request->client_id) : null;
        $employee->assign_staff = $request->assign_staff ? json_encode($request->assign_staff) : null;
        $employee->department_id = $request->department_id;
        $employee->designation_id = $request->designation_id;
        $employee->accessible_departments = $request->accessible_departments ? json_encode($request->accessible_departments) : null;
    
        if ($request->password) {
            $employee->password = Hash::make($request->password);
        }
    
        $employee->save();
        
        // Remove old roles and assign new one
        $employee->syncRoles([$request->role]);
        
        return redirect()->route('admin.employees')->with('success', 'Employee updated successfully.');
    }
    
    public function deleteEmployee($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();
    
        return redirect()->route('admin.employees')->with('success', 'Employee deleted successfully.');
    }
    
    // Client
    /*
    public function assignStaff(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'employee_id' => 'required|array',
        ]);
    
        // Get employees that match selected IDs and update their client_id
        foreach ($request->employee_id as $empId) {
            $employee = Employee::find($empId);
            if ($employee) {
                $existingClients = json_decode($employee->client_id ?? '[]', true);
                if (!in_array($request->client_id, $existingClients)) {
                    $existingClients[] = $request->client_id;
                }
                $employee->client_id = json_encode($existingClients);
                $employee->save();
            }
        }
    
        return redirect()->back()->with('success', 'Staff assigned successfully.');
    }
    */
    
    public function assignStaff(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'employee_id' => 'nullable|array', // nullable if no one is selected
        ]);
    
        $clientId = $request->client_id;
        $selectedEmployeeIds = $request->employee_id ?? []; // fallback to empty array if null
    
        // STEP 1: Remove this client_id from all employees who have it
        $employeesWithClient = Employee::whereNotNull('client_id')->get();
        foreach ($employeesWithClient as $employee) {
            $clientIds = json_decode($employee->client_id ?? '[]', true);
            $updatedClientIds = array_values(array_diff($clientIds, [$clientId])); // remove clientId
            $employee->client_id = json_encode($updatedClientIds);
            $employee->save();
        }
    
        // STEP 2: Assign this client to selected employees
        foreach ($selectedEmployeeIds as $empId) {
            $employee = Employee::find($empId);
            if ($employee) {
                $clientIds = json_decode($employee->client_id ?? '[]', true);
                if (!in_array($clientId, $clientIds)) {
                    $clientIds[] = $clientId;
                }
                $employee->client_id = json_encode($clientIds);
                $employee->save();
            }
        }
    
        return redirect()->back()->with('success', 'Staff assigned successfully.');
    }

    
    public function client()
    {
        $client = Client::orderBy('id','asc')->get();
        $employee = Employee::get();
        return view('admin.client.index', compact('client','employee'));
    }
    
    public function editClient($id)
    {
        $client = Client::findOrFail($id);
        return view('admin.client.edit', compact('client'));
    }
    
    public function updateClient(Request $request, $id)
    {
        $client = Client::findOrFail($id);
    
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:clients,email,' . $id,
            'password' => 'nullable|string|min:6',
        ]);
    
        $client->name = $request->name;
        $client->email = $request->email;
    
        if ($request->password) {
            $client->password = Hash::make($request->password);
        }
    
        $client->save();
    
        return redirect()->route('admin.client')->with('success', 'Client updated successfully.');
    }
    
    public function deleteClient($id)
    {
        $client = Client::findOrFail($id);
        $client->delete();
    
        return redirect()->route('admin.client')->with('success', 'Client deleted successfully.');
    }
    
    // VAT Registration
    public function VatRegistration()
    {
        $data = VatRegistration::all();

        return view('admin.registration.vatregistration.index', compact('data'));
    }
    
    public function VatRegistrationDetails($id)
    {
        $registration = VatRegistration::with('client')->findOrFail($id);
        
        return view('admin.registration.vatregistration.show', compact('registration'));
    }
    
    public function VatRegistrationUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $registration = VatRegistration::findOrFail($id);
        $registration->status = $request->status;
        $registration->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function VatRegistrationUploadCertificate(Request $request, $id)
    {
        
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $registration = VatRegistration::findOrFail($id);
        $clientId = $registration->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($registration->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("vat_registrations/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $registration->certificate_upload = json_encode($existingFiles);
        $registration->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }
    
    public function VatRegistrationDeleteCertificateFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required',
        ]);
    
        $registration = VatRegistration::findOrFail($id);
        $files = json_decode($registration->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            // Remove file from storage
            \Storage::disk('public')->delete($request->file);
            // Remove file from array
            unset($files[$key]);
            $registration->certificate_upload = json_encode(array_values($files)); // reindex array
            $registration->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }
    
    // corporate tax registration
    public function CorporateTaxRegistration()
    {
        $data = CorporateTaxRegistration::all();
        
        return view('admin.registration.corporatetax.index', compact('data'));
    }
    
    public function CorporateTaxRegistrationDetails($id)
    {
        $corporatetax = CorporateTaxRegistration::with('client')->findOrFail($id);
        
        return view('admin.registration.corporatetax.show', compact('corporatetax'));
    }
    
    
    public function CorporateTaxRegistrationUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $corporatetax = CorporateTaxRegistration::findOrFail($id);
        $corporatetax->status = $request->status;
        $corporatetax->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function CorporateTaxRegistrationUploadCertificate(Request $request, $id)
    {
        
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $corporatetax = CorporateTaxRegistration::findOrFail($id);
        $clientId = $corporatetax->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($corporatetax->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("corporate_tax_registrations/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $corporatetax->certificate_upload = json_encode($existingFiles);
        $corporatetax->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }

    public function CorporateTaxRegistrationDeleteCertificateFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required',
        ]);
    
        $corporatetax = CorporateTaxRegistration::findOrFail($id);
        $files = json_decode($corporatetax->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $corporatetax->certificate_upload = json_encode(array_values($files)); // reindex array
            $corporatetax->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }
    
    // Custom registration
    public function CustomRegistration()
    {
        $data = CustomRegistration::all();
        
        return view('admin.registration.customregistration.index', compact('data'));
    }
    
    public function CustomRegistrationDetails($id)
    {
        $customregistration = CustomRegistration::with('client')->findOrFail($id);
        
        return view('admin.registration.customregistration.show', compact('customregistration'));
    }
    
    public function CustomRegistrationUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $customregistration = CustomRegistration::findOrFail($id);
        $customregistration->status = $request->status;
        $customregistration->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function CustomRegistrationUploadCertificate(Request $request, $id)
    {
        
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $customregistration = CustomRegistration::findOrFail($id);
        $clientId = $customregistration->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($customregistration->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("custom_registrations/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $customregistration->certificate_upload = json_encode($existingFiles);
        $customregistration->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }
    
    public function CustomRegistrationDeleteCertificateFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required',
        ]);
    
        $customregistration = CustomRegistration::findOrFail($id);
        $files = json_decode($customregistration->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $customregistration->certificate_upload = json_encode(array_values($files)); // reindex array
            $customregistration->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }
    
    // GoAml Registration
    public function GoAmlRegistration()
    {
        $data = GoAmlRegistration::all();
        
        return view('admin.registration.goamlregistration.index', compact('data'));
    }
    
    public function GoAmlRegistrationDetails($id)
    {
        $goamlregistration = GoAmlRegistration::with('client')->findOrFail($id);
        
        return view('admin.registration.goamlregistration.show', compact('goamlregistration'));
    }
    
    public function GoAmlRegistrationUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $goamlregistration = GoAmlRegistration::findOrFail($id);
        $goamlregistration->status = $request->status;
        $goamlregistration->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function GoAmlRegistrationUploadCertificate(Request $request, $id)
    {
        
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $goamlregistration = GoAmlRegistration::findOrFail($id);
        $clientId = $goamlregistration->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($goamlregistration->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("goaml_registrations/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $goamlregistration->certificate_upload = json_encode($existingFiles);
        $goamlregistration->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }
    
    public function GoAmlRegistrationDeleteCertificateFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required',
        ]);
    
        $goamlregistration = GoAmlRegistration::findOrFail($id);
        $files = json_decode($goamlregistration->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $goamlregistration->certificate_upload = json_encode(array_values($files)); // reindex array
            $goamlregistration->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }
    
    // Vat Return Filing
    public function VatReturnFiling()
    {
        $data = VatReturnFiling::all();
        
        return view('admin.vatfiling.vatreturnfiling.index', compact('data'));
    }
    
    public function VatReturnFilingDetails($id)
    {
        $vatreturnfiling = VatReturnFiling::with('client')->findOrFail($id);
        
        return view('admin.vatfiling.vatreturnfiling.show', compact('vatreturnfiling'));
    }
    
    public function VatReturnFilingUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $vatreturnfiling = VatReturnFiling::findOrFail($id);
        $vatreturnfiling->status = $request->status;
        $vatreturnfiling->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function VatReturnFilingUploadCertificate(Request $request, $id)
    {
        
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $vatreturnfiling = VatReturnFiling::findOrFail($id);
        $clientId = $vatreturnfiling->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($vatreturnfiling->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("vatreturn_filing/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $vatreturnfiling->certificate_upload = json_encode($existingFiles);
        $vatreturnfiling->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }
    
    public function VatReturnFilingDeleteCertificateFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required',
        ]);
    
        $vatreturnfiling = VatReturnFiling::findOrFail($id);
        $files = json_decode($vatreturnfiling->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $vatreturnfiling->certificate_upload = json_encode(array_values($files)); // reindex array
            $vatreturnfiling->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }
    
    // Audit
    public function Audit()
    {
        $data = Audit::all();
        
        return view('admin.audit.index', compact('data'));
    }
    
    public function AuditDetails($id)
    {
        $audit = Audit::with('client')->findOrFail($id);
        
        return view('admin.audit.show', compact('audit'));
    }
    
    public function AuditUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $audit = Audit::findOrFail($id);
        $audit->status = $request->status;
        $audit->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function AuditUploadCertificate(Request $request, $id)
    {
        
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $audit = Audit::findOrFail($id);
        $clientId = $audit->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($audit->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("audit/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $audit->certificate_upload = json_encode($existingFiles);
        $audit->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }
    
    public function AuditDeleteCertificateFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required',
        ]);
    
        $audit = Audit::findOrFail($id);
        $files = json_decode($audit->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $audit->certificate_upload = json_encode(array_values($files)); // reindex array
            $audit->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }
    
    // CT Return Filing
    public function CTReturnFiling()
    {
        $data = CorporateTaxReturnFiling::all();
        
        return view('admin.corporatetax.ctreturnfiling.index', compact('data'));
    }
    
    public function CTReturnFilingDetails($id)
    {
        $ctreturnfiling = CorporateTaxReturnFiling::with('client')->findOrFail($id);
        
        return view('admin.corporatetax.ctreturnfiling.show', compact('ctreturnfiling'));
    }
    
    public function CTReturnFilingUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $ctreturnfiling = CorporateTaxReturnFiling::findOrFail($id);
        $ctreturnfiling->status = $request->status;
        $ctreturnfiling->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function CTReturnFilingUploadCertificate(Request $request, $id)
    {
        
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $ctreturnfiling = CorporateTaxReturnFiling::findOrFail($id);
        $clientId = $ctreturnfiling->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($ctreturnfiling->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("corporatetax_return_filing/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $ctreturnfiling->certificate_upload = json_encode($existingFiles);
        $ctreturnfiling->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }
    
    public function CTReturnFilingDeleteCertificateFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required',
        ]);
    
        $ctreturnfiling = CorporateTaxReturnFiling::findOrFail($id);
        $files = json_decode($ctreturnfiling->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $ctreturnfiling->certificate_upload = json_encode(array_values($files)); // reindex array
            $ctreturnfiling->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }
    
    // Business Setup New Country
    public function NewCountry()
    {
        $data = BusinessSetupNewToCountry::all();
        
        return view('admin.businesssetup.newcountry.index', compact('data'));
    }
    
    public function NewCountryDetails($id)
    {
        $newcountry = BusinessSetupNewToCountry::with('client')->findOrFail($id);
        
        return view('admin.businesssetup.newcountry.show', compact('newcountry'));
    }
    
    public function NewCountryUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $newcountry = BusinessSetupNewToCountry::findOrFail($id);
        $newcountry->status = $request->status;
        $newcountry->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function NewCountryUploadCertificate(Request $request, $id)
    {
        
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $newcountry = BusinessSetupNewToCountry::findOrFail($id);
        $clientId = $newcountry->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($newcountry->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("businesssetup_newtocountry/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $newcountry->certificate_upload = json_encode($existingFiles);
        $newcountry->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }
    
    public function NewCountryDeleteCertificateFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required',
        ]);
    
        $newcountry = BusinessSetupNewToCountry::findOrFail($id);
        $files = json_decode($newcountry->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $newcountry->certificate_upload = json_encode(array_values($files)); // reindex array
            $newcountry->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }
    
    // Business UAE Resident
    public function UaeResident()
    {
        $data = BusinessSetupUaeResident::all();
        
        return view('admin.businesssetup.uaeresident.index', compact('data'));
    }
    
    public function UaeResidentDetails($id)
    {
        $uaeresident = BusinessSetupUaeResident::with('client')->findOrFail($id);
        
        return view('admin.businesssetup.uaeresident.show', compact('uaeresident'));
    }
    
    public function UaeResidentUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $uaeresident = BusinessSetupUaeResident::findOrFail($id);
        $uaeresident->status = $request->status;
        $uaeresident->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function UaeResidentUploadCertificate(Request $request, $id)
    {
        
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $uaeresident = BusinessSetupUaeResident::findOrFail($id);
        $clientId = $uaeresident->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($uaeresident->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("businesssetup_uaeresident/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $uaeresident->certificate_upload = json_encode($existingFiles);
        $uaeresident->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }
    
    public function UaeResidentDeleteCertificateFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required',
        ]);
    
        $uaeresident = BusinessSetupUaeResident::findOrFail($id);
        $files = json_decode($uaeresident->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $uaeresident->certificate_upload = json_encode(array_values($files)); // reindex array
            $uaeresident->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }
    
    // Business Setup - Trade License Renewal
    public function TradeLicenseRenewal()
    {
        $data = TradeLicenseRenewal::all();
        
        return view('admin.businesssetup.tradelicenserenewal.index', compact('data'));
    }
    
    public function TradeLicenseRenewalDetails($id)
    {
        $tradelicenserenewal = TradeLicenseRenewal::with('client')->findOrFail($id);
        
        return view('admin.businesssetup.tradelicenserenewal.show', compact('tradelicenserenewal'));
    }
    
    public function TradeLicenseRenewalUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $tradelicenserenewal = TradeLicenseRenewal::findOrFail($id);
        $tradelicenserenewal->status = $request->status;
        $tradelicenserenewal->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function TradeLicenseRenewalUploadCertificate(Request $request, $id)
    {
        
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $tradelicenserenewal = TradeLicenseRenewal::findOrFail($id);
        $clientId = $tradelicenserenewal->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($tradelicenserenewal->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("tradelicense_renewal/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $tradelicenserenewal->certificate_upload = json_encode($existingFiles);
        $tradelicenserenewal->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }
    
    public function TradeLicenseRenewalDeleteCertificateFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required',
        ]);
    
        $tradelicenserenewal = TradeLicenseRenewal::findOrFail($id);
        $files = json_decode($tradelicenserenewal->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $tradelicenserenewal->certificate_upload = json_encode(array_values($files)); // reindex array
            $tradelicenserenewal->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }
    
    // Business Setup - Company Account Mainland
    public function Mainland()
    {
        $data = CompanyBankAccountMainland::all();
        
        return view('admin.businesssetup.mainland.index', compact('data'));
    }
    
    public function MainlandDetails($id)
    {
        $mainland = CompanyBankAccountMainland::with('client')->findOrFail($id);
        
        return view('admin.businesssetup.mainland.show', compact('mainland'));
    }
    
    public function MainlandUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $mainland = CompanyBankAccountMainland::findOrFail($id);
        $mainland->status = $request->status;
        $mainland->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function MainlandUploadCertificate(Request $request, $id)
    {
        
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $mainland = CompanyBankAccountMainland::findOrFail($id);
        $clientId = $mainland->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($mainland->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("company_bankaccount_mainland/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $mainland->certificate_upload = json_encode($existingFiles);
        $mainland->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }
    
    public function MainlandDeleteCertificateFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required',
        ]);
    
        $mainland = CompanyBankAccountMainland::findOrFail($id);
        $files = json_decode($mainland->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $mainland->certificate_upload = json_encode(array_values($files)); // reindex array
            $mainland->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }
    
    // Business Setup - Company Account Freezone
    public function Freezone()
    {
        $data = CompanyBankAccountFreezone::all();
        
        return view('admin.businesssetup.freezone.index', compact('data'));
    }
    
    public function FreezoneDetails($id)
    {
        $freezone = CompanyBankAccountFreezone::with('client')->findOrFail($id);
        
        return view('admin.businesssetup.freezone.show', compact('freezone'));
    }
    
    public function FreezoneUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $freezone = CompanyBankAccountFreezone::findOrFail($id);
        $freezone->status = $request->status;
        $freezone->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function FreezoneUploadCertificate(Request $request, $id)
    {
        
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $freezone = CompanyBankAccountFreezone::findOrFail($id);
        $clientId = $freezone->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($freezone->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("company_bankaccount_freezone/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $freezone->certificate_upload = json_encode($existingFiles);
        $freezone->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }
    
    public function FreezoneDeleteCertificateFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required',
        ]);
    
        $freezone = CompanyBankAccountFreezone::findOrFail($id);
        $files = json_decode($freezone->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $freezone->certificate_upload = json_encode(array_values($files)); // reindex array
            $freezone->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }
    
    // Business Setup - Visa Application
    public function VisaApplication()
    {
        $data = VisaApplication::all();
        
        return view('admin.businesssetup.visaapplication.index', compact('data'));
    }
    
    public function VisaApplicationDetails($id)
    {
        $visaapplication = VisaApplication::with('client')->findOrFail($id);
        
        return view('admin.businesssetup.visaapplication.show', compact('visaapplication'));
    }
    
    public function VisaApplicationUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $visaapplication = VisaApplication::findOrFail($id);
        $visaapplication->status = $request->status;
        $visaapplication->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function VisaApplicationUploadCertificate(Request $request, $id)
    {
        
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $visaapplication = VisaApplication::findOrFail($id);
        $clientId = $visaapplication->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($visaapplication->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("visa_application/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $visaapplication->certificate_upload = json_encode($existingFiles);
        $visaapplication->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }
    
    public function VisaApplicationDeleteCertificateFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required',
        ]);
    
        $visaapplication = VisaApplication::findOrFail($id);
        $files = json_decode($visaapplication->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $visaapplication->certificate_upload = json_encode(array_values($files)); // reindex array
            $visaapplication->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }
    
    // Book Keeping Backlog
    public function BookKeepingbacklog()
    {
        $data = BookKeepingBacklog::all();
        
        return view('admin.bookkeeping.backlog.index', compact('data'));
    }

    public function BookKeepingDetails($id)
    {
        $backlog = BookKeepingBacklog::with('client')->findOrFail($id);
        
        return view('admin.bookkeeping.backlog.show', compact('backlog'));
    }

    public function BookKeepingUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $audit = BookKeepingBacklog::findOrFail($id);
        $audit->status = $request->status;
        $audit->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function BookKeepingUploadCertificate(Request $request, $id)
    {
        
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $audit = BookKeepingBacklog::findOrFail($id);
        $clientId = $audit->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($audit->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("bookkeeping_backlog/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $audit->certificate_upload = json_encode($existingFiles);
        $audit->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }
    
    public function BookKeepingDeleteCertificateFile(Request $request, $id)
    {
        
        $request->validate([
            'file' => 'required',
        ]);
    
        $backlog = BookKeepingBacklog::findOrFail($id);
        $files = json_decode($backlog->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $backlog->certificate_upload = json_encode(array_values($files)); // reindex array
            $backlog->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }

    // Book Keeping - Services
    public function BookKeepingservices()
    {
        $data = BookKeepingService::all();
        
        return view('admin.bookkeeping.services.index', compact('data'));
    }

    public function BookKeepingServicesDetails($id)
    {
        $services = BookKeepingService::with('client')->findOrFail($id);
        
        return view('admin.bookkeeping.services.show', compact('services'));
    }

    public function BookKeepingServicesUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $audit = BookKeepingService::findOrFail($id);
        $audit->status = $request->status;
        $audit->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function BookKeepingServicesUploadCertificate(Request $request, $id)
    {
        
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $audit = BookKeepingService::findOrFail($id);
        $clientId = $audit->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($audit->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("bookkeeping_service/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $audit->certificate_upload = json_encode($existingFiles);
        $audit->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }
    
    public function BookKeepingServicesDeleteCertificateFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required',
        ]);
    
        $audit = BookKeepingService::findOrFail($id);
        $files = json_decode($audit->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $audit->certificate_upload = json_encode(array_values($files)); // reindex array
            $audit->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }

    //Book Keeping - VAT Filing
    public function VATFiling()
    {
        $data = BookKeepingVatfiling::all();
        
        return view('admin.bookkeeping.vatfiling.index', compact('data'));
    }

    public function VATFilingDetails($id)
    {
        $vatfiling = BookKeepingVatfiling::with('client')->findOrFail($id);
        
        return view('admin.bookkeeping.vatfiling.show', compact('vatfiling'));
    }

    public function VATFilingUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $vatfiling = BookKeepingVatfiling::findOrFail($id);
        $vatfiling->status = $request->status;
        $vatfiling->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function VATFilingUploadCertificate(Request $request, $id)
    {
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $vatfiling = BookKeepingVatfiling::findOrFail($id);
        $clientId = $vatfiling->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($vatfiling->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("bookkeeping_vatfiling/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $vatfiling->certificate_upload = json_encode($existingFiles);
        $vatfiling->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }
    
    public function VATFilingDeleteCertificateFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required',
        ]);
    
        $vatfiling = BookKeepingVatfiling::findOrFail($id);
        $files = json_decode($vatfiling->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $vatfiling->certificate_upload = json_encode(array_values($files)); // reindex array
            $vatfiling->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }

    // Book Keeping - CT Filing
    public function CTFiling()
    {
        $data = BookKeepingCtfiling::all();
        
        return view('admin.bookkeeping.ctfiling.index', compact('data'));
    }

    public function CTFilingDetails($id)
    {
        $ctfiling = BookKeepingCtfiling::with('client')->findOrFail($id);
        
        return view('admin.bookkeeping.ctfiling.show', compact('ctfiling'));
    }

    public function CTFilingUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);
    
        $ctfiling = BookKeepingCtfiling::findOrFail($id);
        $ctfiling->status = $request->status;
        $ctfiling->save();
    
        return back()->with('success', 'Status updated successfully.');
    }
    
    public function CTFilingUploadCertificate(Request $request, $id)
    {
        
        $request->validate([
            'certificate_upload' => 'required|array',
            'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
        ]);
    
        $ctfiling = BookKeepingCtfiling::findOrFail($id);
        $clientId = $ctfiling->client_id;
        
        // dd($clientId);
        
        $existingFiles = json_decode($ctfiling->certificate_upload, true) ?? [];
    
        if ($request->hasFile('certificate_upload')) {
            foreach ($request->file('certificate_upload') as $file) {
                $path = $file->store("bookkeeping_ctfiling/{$clientId}/certificate_upload", 'public');
                $existingFiles[] = $path;
            }
        }
    
        $ctfiling->certificate_upload = json_encode($existingFiles);
        $ctfiling->save();
    
        return back()->with('success', 'Certificate(s) uploaded successfully.');
    }
    
    public function CTFilingDeleteCertificateFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required',
        ]);
    
        $ctfiling = BookKeepingCtfiling::findOrFail($id);
        $files = json_decode($ctfiling->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $ctfiling->certificate_upload = json_encode(array_values($files)); // reindex array
            $ctfiling->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
    }
    
}
