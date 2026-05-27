<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
use App\Models\Client;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;
use App\Models\ModuleDepartmentAccess;
use App\Models\BookKeepingBacklog;
use App\Models\BookKeepingService;
use App\Models\BookKeepingVatfiling;
use App\Models\BookKeepingCtfiling;

use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class EmployeeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    
    public function index()
    {
        return view('employee.dashboard');
    }
    
    // Employee
    public function employees()
    {
        if (auth()->guard('employee')->user()->can('Manage Employee'))
        {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            if (empty($accessibleDepartments)) {
                // If the employee has no department access, show error
                return redirect()->back()->with('error', __('Permission denied.'));
            }
    
            // Show only employees from allowed departments
            $employee = Employee::whereIn('department_id', $accessibleDepartments)->get();
            $clients = Client::pluck('name', 'id')->toArray();
    
            return view('employee.employee.index', compact('employee', 'clients'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function createEmployee()
    {
        if (auth()->guard('employee')->user()->can('Create Employee'))
        {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
        
            $roles = Role::all();
            $clients = Client::all();
            $departments = Department::whereIn('id', $accessibleDepartments)->get();
            $designations = Designation::all();
        
            $employees = Employee::whereIn('department_id', $accessibleDepartments)->get();
        
            return view('employee.employee.create', compact('employees', 'roles', 'clients', 'departments', 'designations'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function storeEmployee(Request $request)
    {
        if (auth()->guard('employee')->user()->can('Create Employee'))
        {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
        
            if (!in_array($request->department_id, $accessibleDepartments)) {
                return redirect()->back()->with('error', 'Unauthorized department assignment.');
            }
        
            $request->validate([
                'name' => 'required|string',
                'email' => 'required|email|unique:employees,email',
                'password' => 'required|string|min:6',
                'role' => 'required|exists:roles,name',
            ]);
        
            $employee = Employee::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'client_id' => $request->client_id ? json_encode($request->client_id) : null,
                'assign_staff' => $request->assign_staff ? json_encode($request->assign_staff) : null,
                'department_id' => $request->department_id,
                'designation_id' => $request->designation_id,
            ]);
        
            $employee->assignRole($request->role);
        
            return redirect()->route('employee.employees')->with('success', 'Employee created successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    
    public function editEmployee($id)
    {
        if (auth()->guard('employee')->user()->can('Edit Employee'))
        {
            $employee = Employee::findOrFail($id);
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
        
            if (!in_array($employee->department_id, $accessibleDepartments)) {
                return redirect()->back()->with('error', 'Access denied for this employee.');
            }
        
            $clients = Client::all();
            $roles = Role::all();
            $departments = Department::whereIn('id', $accessibleDepartments)->get();
            $designations = Designation::all();
            $employees = Employee::whereIn('department_id', $accessibleDepartments)->get();
        
            return view('employee.employee.edit', compact('employee', 'roles', 'clients', 'departments', 'designations', 'employees'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    
    public function updateEmployee(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Employee'))
        {
            $employee = Employee::findOrFail($id);
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
        
            if (!in_array($employee->department_id, $accessibleDepartments)) {
                return redirect()->back()->with('error', 'Access denied for this employee.');
            }
        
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
        
            if ($request->password) {
                $employee->password = Hash::make($request->password);
            }
        
            $employee->save();
            $employee->syncRoles([$request->role]);
        
            return redirect()->route('employee.employees')->with('success', 'Employee updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function deleteEmployee($id)
    {
        if (auth()->guard('employee')->user()->can('Delete Employee'))
        {
            $employee = Employee::findOrFail($id);
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
        
            if (!in_array($employee->department_id, $accessibleDepartments)) {
                return redirect()->back()->with('error', 'Access denied for this employee.');
            }
        
            $employee->delete();
        
            return redirect()->route('employee.employees')->with('success', 'Employee deleted successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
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
            'employee_id' => 'nullable|array', // allow no selection
        ]);
    
        $clientId = $request->client_id;
        $selectedEmployeeIds = $request->employee_id ?? []; // fallback to []
    
        // STEP 1: Remove this client from all employees
        $employeesWithClient = Employee::whereNotNull('client_id')->get();
        foreach ($employeesWithClient as $employee) {
            $clientIds = json_decode($employee->client_id ?? '[]', true);
            $updatedClientIds = array_values(array_diff($clientIds, [$clientId]));
            $employee->client_id = json_encode($updatedClientIds);
            $employee->save();
        }
    
        // STEP 2: Add this client to selected employees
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


    // Client
    /*
    public function client()
    {
        if (auth()->guard('employee')->user()->can('Manage Client'))
        {
            $client = Client::orderBy('id','asc')->get();
            
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            if (empty($accessibleDepartments)) {
                // If the employee has no department access, show error
                return redirect()->back()->with('error', __('Permission denied.'));
            }
    
            // Show only employees from allowed departments
            $employee = Employee::whereIn('department_id', $accessibleDepartments)->get();
            
            return view('employee.client.index', compact('client','employee'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    */
    
    /*
    // old code - 25-07-2025
    public function client()
    {
        if (auth()->guard('employee')->user()->can('Manage Client')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // Clients assigned to current employee
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // Employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
    
            // Clients assigned to employees in those departments
            $departmentClientIds = Employee::whereIn('id', $employeeIds)
                ->pluck('client_id')
                ->filter()
                ->flatMap(function ($item) {
                    return json_decode($item, true);
                })
                ->unique()
                ->values()
                ->toArray();
    
            // Merge all clients
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Fetch clients
            $client = Client::whereIn('id', $allClientIds)->orderBy('id', 'asc')->get();
    
            // Fetch employees in accessible departments
            $employee = Employee::whereIn('department_id', $accessibleDepartments)->get();
    
            // Build assigned staff list for each client
            
            
            $assignedStaffMap = [];
    
            foreach ($client as $cl) {
                $assignedStaff = Employee::whereJsonContains('client_id', (string)$cl->id)
                    ->when(!empty($accessibleDepartments), function ($query) use ($accessibleDepartments) {
                        return $query->whereIn('department_id', $accessibleDepartments);
                    }, function ($query) use ($currentEmployee) {
                        return $query->where('id', $currentEmployee->id);
                    })
                    ->pluck('name')
                    ->toArray();
            
                $assignedStaffMap[$cl->id] = $assignedStaff;
            }

            return view('employee.client.index', compact('client', 'employee', 'assignedStaffMap'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    */
    
    
    // 26-07-2025
    /*
    public function client()
    {
        if (auth()->guard('employee')->user()->can('Manage Client')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Clients manually assigned to current employee
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
    
            $departmentClientIds = Employee::whereIn('id', $employeeIds)
                ->pluck('client_id')
                ->filter(function ($item) {
                    return !is_null($item) && is_array(json_decode($item, true));
                })
                ->flatMap(function ($item) {
                    return json_decode($item, true);
                })
                ->unique()
                ->toArray();
    
            // STEP 3: Clients assigned to employees under this manager (assign_staff)
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
    
            $managedClientIds = Employee::whereIn('id', $managedEmployeeIds)
                ->pluck('client_id')
                ->filter(function ($item) {
                    return !is_null($item) && is_array(json_decode($item, true));
                })
                ->flatMap(function ($item) {
                    return json_decode($item, true);
                })
                ->unique()
                ->toArray();
    
            // STEP 4: All clients already assigned to any employee (used to exclude from module-based list)
            $allAssignedClientIds = Employee::pluck('client_id')
                ->filter(function ($item) {
                    return !is_null($item) && is_array(json_decode($item, true));
                })
                ->flatMap(function ($item) {
                    return json_decode($item, true);
                })
                ->unique()
                ->toArray();
    
            // STEP 5: Module-based clients (only if department has access & client not already assigned)
            $moduleClientIds = [];
    
            if (!empty($accessibleDepartments)) {
                $modules = ModuleDepartmentAccess::whereIn('department_id', $accessibleDepartments)->get();
    
                foreach ($modules as $moduleAccess) {
                    $modelClass = 'App\\Models\\' . $moduleAccess->module_name;
                    if (class_exists($modelClass)) {
                        $clients = $modelClass::select('client_id')->distinct()->pluck('client_id')->toArray();
                        $unassignedClients = array_diff($clients, $allAssignedClientIds); // remove manually assigned clients
                        $moduleClientIds = array_merge($moduleClientIds, $unassignedClients);
                    }
                }
            }
    
            // Final list of visible client IDs
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->toArray();
    
            // Fetch clients
            $client = Client::whereIn('id', $allClientIds)->orderBy('id', 'asc')->get();
    
            // Fetch employees in accessible departments
            $employee = Employee::whereIn('department_id', $accessibleDepartments)->get();
    
            // Build assigned staff map
            $assignedStaffMap = [];
            foreach ($client as $cl) {
                $assignedStaff = Employee::whereJsonContains('client_id', (string)$cl->id)
                    ->when(!empty($accessibleDepartments), function ($query) use ($accessibleDepartments) {
                        return $query->whereIn('department_id', $accessibleDepartments);
                    }, function ($query) use ($currentEmployee) {
                        return $query->where('id', $currentEmployee->id);
                    })
                    ->pluck('name')
                    ->toArray();
    
                $assignedStaffMap[$cl->id] = $assignedStaff;
            }
    
            return view('employee.client.index', compact('client', 'employee', 'assignedStaffMap'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    */
    private function decodeValidJsonArray($collection)
    {
        return $collection->filter(function ($item) {
                return !is_null($item) && is_array(json_decode($item, true));
            })
            ->flatMap(function ($item) {
                return json_decode($item, true);
            })
            ->unique()
            ->values()
            ->toArray();
    }
    
    /*
    public function client()
    {
        if (auth()->guard('employee')->user()->can('Manage Client')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Clients manually assigned to current employee
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients assigned to employees under this manager (assign_staff)
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All clients manually assigned to any employee (to exclude from module data)
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Clients from modules (only if not manually assigned + department access allowed)
            $moduleClientIds = [];
    
            if (!empty($accessibleDepartments)) {
                $modules = ModuleDepartmentAccess::whereIn('department_id', $accessibleDepartments)->get();
    
                foreach ($modules as $moduleAccess) {
                    $modelClass = 'App\\Models\\' . $moduleAccess->module_name;
                    if (class_exists($modelClass)) {
                        $clients = $modelClass::select('client_id')->distinct()->pluck('client_id')->toArray();
                        $unassignedClients = array_diff($clients, $allAssignedClientIds); // exclude already assigned
                        $moduleClientIds = collect($moduleClientIds)->merge($unassignedClients)->unique()->values()->toArray();
                    }
                }
            }
    
            // Final list of visible client IDs
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Fetch clients
            $client = Client::whereIn('id', $allClientIds)->orderBy('id', 'asc')->get();
    
            // Employees in accessible departments
            $employee = Employee::whereIn('department_id', $accessibleDepartments)->get();
    
            // Build assigned staff map
            $assignedStaffMap = [];
            foreach ($client as $cl) {
                $assignedStaff = Employee::whereJsonContains('client_id', (string)$cl->id)
                    ->when(!empty($accessibleDepartments), function ($query) use ($accessibleDepartments) {
                        return $query->whereIn('department_id', $accessibleDepartments);
                    }, function ($query) use ($currentEmployee) {
                        return $query->where('id', $currentEmployee->id);
                    })
                    ->pluck('name')
                    ->toArray();
    
                $assignedStaffMap[$cl->id] = $assignedStaff;
            }
    
            return view('employee.client.index', compact('client', 'employee', 'assignedStaffMap'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    */
    
    public function client()
    {
        if (auth()->guard('employee')->user()->can('Manage Client')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Clients manually assigned to current employee
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients assigned to employees under this manager (assign_staff)
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All manually assigned clients (to any employee)
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Clients from modules (allow even if assigned, if department access is allowed)
            $moduleClientIds = [];
    
            if (!empty($accessibleDepartments)) {
                $modules = ModuleDepartmentAccess::whereIn('department_id', $accessibleDepartments)->get();
    
                foreach ($modules as $moduleAccess) {
                    $modelClass = 'App\\Models\\' . $moduleAccess->module_name;
    
                    if (class_exists($modelClass)) {
                        $clients = $modelClass::select('client_id')->distinct()->pluck('client_id')->toArray();
    
                        foreach ($clients as $clientId) {
                            $isAssigned = in_array($clientId, $allAssignedClientIds);
                            $isDeptAllowed = in_array($moduleAccess->department_id, $accessibleDepartments);
    
                            if (!$isAssigned || $isDeptAllowed) {
                                $moduleClientIds[] = $clientId;
                            }
                        }
                    }
                }
            }
    
            // Final list of visible client IDs
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Fetch clients
            $client = Client::whereIn('id', $allClientIds)->orderBy('id', 'asc')->get();
    
            // Employees in accessible departments
            $employee = Employee::whereIn('department_id', $accessibleDepartments)->get();
    
            // Build assigned staff map
            $assignedStaffMap = [];
            foreach ($client as $cl) {
                $assignedStaff = Employee::whereJsonContains('client_id', (string)$cl->id)
                    ->when(!empty($accessibleDepartments), function ($query) use ($accessibleDepartments) {
                        return $query->whereIn('department_id', $accessibleDepartments);
                    }, function ($query) use ($currentEmployee) {
                        return $query->where('id', $currentEmployee->id);
                    })
                    ->pluck('name')
                    ->toArray();
    
                $assignedStaffMap[$cl->id] = $assignedStaff;
            }
    
            return view('employee.client.index', compact('client', 'employee', 'assignedStaffMap'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function editClient($id)
    {
        if (auth()->guard('employee')->user()->can('Edit Client'))
        {
            $client = Client::findOrFail($id);
            return view('employee.client.edit', compact('client'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function updateClient(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Client'))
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
        
            return redirect()->route('employee.client')->with('success', 'Client updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function deleteClient($id)
    {
        if (auth()->guard('employee')->user()->can('Delete Client'))
        {
            $client = Client::findOrFail($id);
            $client->delete();
        
            return redirect()->route('employee.client')->with('success', 'Client deleted successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    
    // Vat Registration
    /*
    public function VatRegistration()
    {
        if (auth()->guard('employee')->user()->can('Manage Vat Registration'))
        {
            $data = VatRegistration::all();
            // dd($data);
            
            return view('employee.registration.vatregistration.index', compact('data'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    */
    
    public function VatRegistration()
    {
        if (auth()->guard('employee')->user()->can('Manage Vat Registration')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Clients manually assigned to current employee
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients managed by this employee
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All manually assigned clients (for module check)
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Clients from VatRegistration model
            $moduleClientIds = [];
            $vatClientIds = VatRegistration::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($vatClientIds as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'VatRegistration')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Merge all visible client IDs
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Finally fetch VatRegistration entries
            $data = VatRegistration::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.registration.vatregistration.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    
    public function VatRegistrationDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Vat Registration'))
        {
            // Fetch the VatRegistration and associated Client data
            $registration = VatRegistration::with('client')->findOrFail($id);
            
            // Return the client details view with the fetched data
            return view('employee.registration.vatregistration.show', compact('registration'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function VatRegistrationUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Vat Registration'))
        {
            
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $registration = VatRegistration::findOrFail($id);
            $registration->status = $request->status;
            $registration->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function VatRegistrationUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Vat Registration'))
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
                    
                    // Encrypt
                    // $path = $file->store("vat_registrations/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "vat_registrations/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("vat_registrations/{$clientId}/certificate_upload", $originalName, 'public');

                    $existingFiles[] = $path;
                }
            }
        
            $registration->certificate_upload = json_encode($existingFiles);
            $registration->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function VatRegistrationDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Vat Registration'))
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
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    
    
    
    // corporate tax registration
    /*
    public function CorporateTaxRegistration()
    {
        if (auth()->guard('employee')->user()->can('Manage Corporatetax Registration'))
        {
            $data = CorporateTaxRegistration::all();
            
            return view('employee.registration.corporatetax.index', compact('data'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    */
    
    public function CorporateTaxRegistration()
    {
        if (auth()->guard('employee')->user()->can('Manage Corporatetax Registration')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Clients manually assigned to current employee
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients managed by this employee
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All manually assigned clients (for module check)
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Clients from CorporateTaxRegistration model
            $moduleClientIds = [];
            $ctClientIds = CorporateTaxRegistration::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($ctClientIds as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'CorporateTaxRegistration')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Merge all visible client IDs
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Fetch CorporateTaxRegistration records
            $data = CorporateTaxRegistration::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.registration.corporatetax.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function CorporateTaxRegistrationDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Corporatetax Registration'))
        {
            $corporatetax = CorporateTaxRegistration::with('client')->findOrFail($id);
            
            return view('employee.registration.corporatetax.show', compact('corporatetax'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function CorporateTaxRegistrationUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Corporatetax Registration')) 
        {
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $corporatetax = CorporateTaxRegistration::findOrFail($id);
            $corporatetax->status = $request->status;
            $corporatetax->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function CorporateTaxRegistrationUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Corporatetax Registration'))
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
                    
                    // Encrypt
                    // $path = $file->store("corporate_tax_registrations/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "corporate_tax_registrations/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("corporate_tax_registrations/{$clientId}/certificate_upload", $originalName, 'public');
                    
                    $existingFiles[] = $path;
                }
            }
        
            $corporatetax->certificate_upload = json_encode($existingFiles);
            $corporatetax->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    
    public function CorporateTaxRegistrationDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Corporatetax Registration'))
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
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    // Custom registration
    /*
    public function CustomRegistration()
    {
        if (auth()->guard('employee')->user()->can('Manage Custom Registration'))
        {
            $data = CustomRegistration::all();
            
            return view('employee.registration.customregistration.index', compact('data'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    */
    
    public function CustomRegistration()
    {
        if (auth()->guard('employee')->user()->can('Manage Custom Registration')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Clients manually assigned to current employee
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients managed by this employee
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All manually assigned clients
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Clients from CustomRegistration model
            $moduleClientIds = [];
            $customClientIds = CustomRegistration::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($customClientIds as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'CustomRegistration')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Final list of allowed clients
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Fetch only CustomRegistration entries linked to visible clients
            $data = CustomRegistration::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.registration.customregistration.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function CustomRegistrationDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Custom Registration'))
        {
            // Fetch the CustomRegistration and associated Client data
            $customregistration = CustomRegistration::with('client')->findOrFail($id);
            
            // Return the client details view with the fetched data
            return view('employee.registration.customregistration.show', compact('customregistration'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function CustomRegistrationUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Custom Registration')) 
        {
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $customregistration = CustomRegistration::findOrFail($id);
            $customregistration->status = $request->status;
            $customregistration->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function CustomRegistrationUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Custom Registration'))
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
                    
                    // Encrypt
                    // $path = $file->store("custom_registrations/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "custom_registrations/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("custom_registrations/{$clientId}/certificate_upload", $originalName, 'public');
                    
                    $existingFiles[] = $path;
                }
            }
        
            $customregistration->certificate_upload = json_encode($existingFiles);
            $customregistration->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function CustomRegistrationDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Custom Registration'))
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
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    
    
    
    //GoAml Registration
    /*
    public function GoAmlRegistration()
    {
        if (auth()->guard('employee')->user()->can('Manage Goaml Registration'))
        {
            $data = GoAmlRegistration::all();
            
            return view('employee.registration.goamlregistration.index', compact('data'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    */
    
    public function GoAmlRegistration()
    {
        if (auth()->guard('employee')->user()->can('Manage Goaml Registration')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Clients manually assigned to current employee
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients managed by this employee
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All manually assigned clients
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Clients from GoAmlRegistration model
            $moduleClientIds = [];
            $goamlClientIds = GoAmlRegistration::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($goamlClientIds as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'GoAmlRegistration')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Final allowed client IDs
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Final Data
            $data = GoAmlRegistration::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.registration.goamlregistration.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    
    public function GoAmlRegistrationDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Goaml Registration'))
        {
            // Fetch the GoAmlRegistration and associated Client data
            $goamlregistration = GoAmlRegistration::with('client')->findOrFail($id);
            
            // Return the client details view with the fetched data
            return view('employee.registration.goamlregistration.show', compact('goamlregistration'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function GoAmlRegistrationUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Goaml Registration'))
        {
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $goamlregistration = GoAmlRegistration::findOrFail($id);
            $goamlregistration->status = $request->status;
            $goamlregistration->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function GoAmlRegistrationUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Goaml Registration'))   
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
                    
                    // Encrypt
                    // $path = $file->store("goaml_registrations/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "goaml_registrations/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("goaml_registrations/{$clientId}/certificate_upload", $originalName, 'public');
                    
                    $existingFiles[] = $path;
                }
            }
        
            $goamlregistration->certificate_upload = json_encode($existingFiles);
            $goamlregistration->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function GoAmlRegistrationDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Goaml Registration'))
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
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    
    
    
    //Vat Return Filing
    /*
    public function VatReturnFiling()
    {
        if (auth()->guard('employee')->user()->can('Manage Vat Return Filing'))
        {
            $data = VatReturnFiling::all();
            
            return view('employee.vatfiling.vatreturnfiling.index', compact('data'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    */
    
    public function VatReturnFiling()
    {
        if (auth()->guard('employee')->user()->can('Manage Vat Return Filing')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Clients manually assigned to current employee
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients managed by this employee (assign_staff)
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All manually assigned clients (for filtering module access)
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Module-based clients from VatReturnFiling table
            $moduleClientIds = [];
            $vatReturnClientIds = VatReturnFiling::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($vatReturnClientIds as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'VatReturnFiling')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Combine all allowed client IDs
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Fetch only records that match allowed client IDs
            $data = VatReturnFiling::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.vatfiling.vatreturnfiling.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    
    public function VatReturnFilingDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Vat Return Filing'))
        {
            // Fetch the VatReturnFiling and associated Client data
            $vatreturnfiling = VatReturnFiling::with('client')->findOrFail($id);
            
            // Return the client details view with the fetched data
            return view('employee.vatfiling.vatreturnfiling.show', compact('vatreturnfiling'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function VatReturnFilingUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Vat Return Filing'))
        {
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $vatreturnfiling = VatReturnFiling::findOrFail($id);
            $vatreturnfiling->status = $request->status;
            $vatreturnfiling->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function VatReturnFilingUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Vat Return Filing'))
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
                    
                    // Encrypt
                    // $path = $file->store("vatreturn_filing/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "vatreturn_filing/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("vatreturn_filing/{$clientId}/certificate_upload", $originalName, 'public');
                    
                    $existingFiles[] = $path;
                }
            }
        
            $vatreturnfiling->certificate_upload = json_encode($existingFiles);
            $vatreturnfiling->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function VatReturnFilingDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Vat Return Filing'))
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
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    // Audit
    public function Audit()
    {
        if (auth()->guard('employee')->user()->can('Manage Audit')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Clients manually assigned to current employee
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients managed by this employee (assign_staff)
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All manually assigned clients (for filtering module access)
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Module-based clients from Audit table
            $moduleClientIds = [];
            $audit = Audit::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($audit as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'Audit')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Combine all allowed client IDs
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Fetch only records that match allowed client IDs
            $data = Audit::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.audit.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    
    public function AuditDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Audit'))
        {
            // Fetch the Audit and associated Client data
            $audit = Audit::with('client')->findOrFail($id);
            
            // Return the client details view with the fetched data
            return view('employee.audit.show', compact('audit'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function AuditUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Audit'))
        {
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $audit = Audit::findOrFail($id);
            $audit->status = $request->status;
            $audit->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function AuditUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Audit'))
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
                    
                    // Encrypt
                    // $path = $file->store("audit/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "audit/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("audit/{$clientId}/certificate_upload", $originalName, 'public');
                    
                    $existingFiles[] = $path;
                }
            }
        
            $audit->certificate_upload = json_encode($existingFiles);
            $audit->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function AuditDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Audit'))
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
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    
    
    
    //Coporate Tax Return Filing
    /*public function CoporateTaxReturnFiling()
    {
        if (auth()->guard('employee')->user()->can('Manage Corporatetax Return Filing'))
        {
            $data = CorporateTaxReturnFiling::all();
            
            return view('employee.corporatetax.ctreturnfiling.index', compact('data'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    */
    
    public function CoporateTaxReturnFiling()
    {
        if (auth()->guard('employee')->user()->can('Manage Corporatetax Return Filing')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Clients manually assigned to current employee
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients managed by this employee
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All manually assigned clients
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Clients from CorporateTaxReturnFiling model
            $moduleClientIds = [];
            $ctReturnClientIds = CorporateTaxReturnFiling::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($ctReturnClientIds as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'CorporateTaxReturnFiling')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Combine all allowed client IDs
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Fetch data only for visible clients
            $data = CorporateTaxReturnFiling::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.corporatetax.ctreturnfiling.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function CoporateTaxReturnFilingDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Corporatetax Return Filing'))
        {
            // Fetch the CtReturnFiling and associated Client data
            $ctreturnfiling = CorporateTaxReturnFiling::with('client')->findOrFail($id);
            
            // Return the client details view with the fetched data
            return view('employee.corporatetax.ctreturnfiling.show', compact('ctreturnfiling'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function CoporateTaxReturnFilingUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Corporatetax Return Filing'))
        {
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $ctreturnfiling = CorporateTaxReturnFiling::findOrFail($id);
            $ctreturnfiling->status = $request->status;
            $ctreturnfiling->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function CoporateTaxReturnFilingUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Corporatetax Return Filing'))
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
                    
                    // Encrypt
                    // $path = $file->store("corporatetax_return_filing/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "corporatetax_return_filing/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("corporatetax_return_filing/{$clientId}/certificate_upload", $originalName, 'public');
                    
                    $existingFiles[] = $path;
                }
            }
        
            $ctreturnfiling->certificate_upload = json_encode($existingFiles);
            $ctreturnfiling->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function CoporateTaxReturnFilingDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Corporatetax Return Filing'))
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
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    
    
    
    
    
    //Business Setup New to Country
    /*
    public function BusinessSetupNewToCountry()
    {
        if (auth()->guard('employee')->user()->can('Manage Business Setup New Country'))
        {
            $data = BusinessSetupNewToCountry::all();
            
            return view('employee.businesssetup.newcountry.index', compact('data'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    */
    
    public function BusinessSetupNewToCountry()
    {
        if (auth()->guard('employee')->user()->can('Manage Business Setup New Country')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Manually assigned clients
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients managed by current employee
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All manually assigned clients (to exclude duplicates)
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Clients from BusinessSetupNewToCountry model
            $moduleClientIds = [];
            $bsNewClientIds = BusinessSetupNewToCountry::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($bsNewClientIds as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'BusinessSetupNewToCountry')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Merge all access-based clients
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Fetch data only for visible clients
            $data = BusinessSetupNewToCountry::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.businesssetup.newcountry.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function BusinessSetupNewToCountryDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Business Setup New Country'))
        {
            // Fetch the BusinessSetupNewToCountry and associated Client data
            $businesssetupnewtocountry = BusinessSetupNewToCountry::with('client')->findOrFail($id);
            
            // Return the client details view with the fetched data
            return view('employee.businesssetup.newcountry.show', compact('businesssetupnewtocountry'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function BusinessSetupNewToCountryUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Business Setup New Country'))
        {
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $businesssetupnewtocountry = BusinessSetupNewToCountry::findOrFail($id);
            $businesssetupnewtocountry->status = $request->status;
            $businesssetupnewtocountry->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function BusinessSetupNewToCountryUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Business Setup New Country'))
        {
            $request->validate([
                'certificate_upload' => 'required|array',
                'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
            ]);
        
            $businesssetupnewtocountry = BusinessSetupNewToCountry::findOrFail($id);
            $clientId = $businesssetupnewtocountry->client_id;
            
            // dd($clientId);
            
            $existingFiles = json_decode($businesssetupnewtocountry->certificate_upload, true) ?? [];
        
            if ($request->hasFile('certificate_upload')) {
                foreach ($request->file('certificate_upload') as $file) {
                    
                    // Encrypt
                    // $path = $file->store("businesssetup_newtocountry/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "businesssetup_newtocountry/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("businesssetup_newtocountry/{$clientId}/certificate_upload", $originalName, 'public');
                    
                    $existingFiles[] = $path;
                }
            }
        
            $businesssetupnewtocountry->certificate_upload = json_encode($existingFiles);
            $businesssetupnewtocountry->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function BusinessSetupNewToCountryDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Business Setup New Country'))
        {
            $request->validate([
                'file' => 'required',
            ]);
        
            $businesssetupnewtocountry = BusinessSetupNewToCountry::findOrFail($id);
            $files = json_decode($businesssetupnewtocountry->certificate_upload, true) ?? [];
        
            if (($key = array_search($request->file, $files)) !== false) {
                \Storage::disk('public')->delete($request->file);
                unset($files[$key]);
                $businesssetupnewtocountry->certificate_upload = json_encode(array_values($files)); // reindex array
                $businesssetupnewtocountry->save();
            }
        
            return back()->with('success', 'Certificate deleted successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    
    //Business Setup UAE Resident
    /*
    public function BusinessSetupUaeResident()
    {
        if (auth()->guard('employee')->user()->can('Manage Business Setup Uae Resident'))
        {
            $data = BusinessSetupUaeResident::all();
            
            return view('employee.businesssetup.uaeresident.index', compact('data'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    */
    
    public function BusinessSetupUaeResident()
    {
        if (auth()->guard('employee')->user()->can('Manage Business Setup Uae Resident')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Manually assigned clients
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients assigned to employees under this manager (assign_staff)
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All manually assigned clients
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Clients from BusinessSetupUaeResident model
            $moduleClientIds = [];
            $bsResidentClientIds = BusinessSetupUaeResident::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($bsResidentClientIds as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'BusinessSetupUaeResident')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Merge all allowed client IDs
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Final data
            $data = BusinessSetupUaeResident::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.businesssetup.uaeresident.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BusinessSetupUaeResidentDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Business Setup Uae Resident'))
        {
            // Fetch the BusinessSetupUAEResident and associated Client data
            $businesssetupuaeresident = BusinessSetupUaeResident::with('client')->findOrFail($id);
            
            // Return the client details view with the fetched data
            return view('employee.businesssetup.uaeresident.show', compact('businesssetupuaeresident'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function BusinessSetupUaeResidentUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Business Setup Uae Resident'))
        {
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $businesssetupuaeresident = BusinessSetupUaeResident::findOrFail($id);
            $businesssetupuaeresident->status = $request->status;
            $businesssetupuaeresident->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function BusinessSetupUaeResidentUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Business Setup Uae Resident'))
        {
            $request->validate([
                'certificate_upload' => 'required|array',
                'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
            ]);
        
            $businesssetupuaeresident = BusinessSetupUaeResident::findOrFail($id);
            $clientId = $businesssetupuaeresident->client_id;
            
            // dd($clientId);
            
            $existingFiles = json_decode($businesssetupuaeresident->certificate_upload, true) ?? [];
        
            if ($request->hasFile('certificate_upload')) {
                foreach ($request->file('certificate_upload') as $file) {
                    
                    // Encrypt
                    // $path = $file->store("businesssetup_uaeresident/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "businesssetup_uaeresident/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("businesssetup_uaeresident/{$clientId}/certificate_upload", $originalName, 'public');
                    
                    $existingFiles[] = $path;
                }
            }
        
            $businesssetupuaeresident->certificate_upload = json_encode($existingFiles);
            $businesssetupuaeresident->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function BusinessSetupUaeResidentDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Business Setup Uae Resident'))
        {
            $request->validate([
                'file' => 'required',
            ]);
        
            $businesssetupuaeresident = BusinessSetupNewToCountry::findOrFail($id);
            $files = json_decode($businesssetupuaeresident->certificate_upload, true) ?? [];
        
            if (($key = array_search($request->file, $files)) !== false) {
                \Storage::disk('public')->delete($request->file);
                unset($files[$key]);
                $businesssetupuaeresident->certificate_upload = json_encode(array_values($files)); // reindex array
                $businesssetupuaeresident->save();
            }
        
            return back()->with('success', 'Certificate deleted successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    
    
    
    
    //Business Setup - Trade License Renewal
    /*
    public function TradeLicenseRenewal()
    {
        if (auth()->guard('employee')->user()->can('Manage Trade License Renewal'))
        {
            $data = TradeLicenseRenewal::all();
            
            return view('employee.businesssetup.tradelicenserenewal.index', compact('data'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    */
    
    public function TradeLicenseRenewal()
    {
        if (auth()->guard('employee')->user()->can('Manage Trade License Renewal')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Manually assigned clients
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients assigned to employees under this manager (assign_staff)
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All manually assigned clients
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Clients from TradeLicenseRenewal module (based on access)
            $moduleClientIds = [];
            $licenseClientIds = TradeLicenseRenewal::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($licenseClientIds as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'TradeLicenseRenewal')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Final combined list of client IDs
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Get TradeLicenseRenewal records
            $data = TradeLicenseRenewal::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.businesssetup.tradelicenserenewal.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    
    public function TradeLicenseRenewalDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Trade License Renewal'))
        {
            // Fetch the TradeLicenseRenewal and associated Client data
            $tradelicenserenewal = TradeLicenseRenewal::with('client')->findOrFail($id);
            
            // Return the client details view with the fetched data
            return view('employee.businesssetup.tradelicenserenewal.show', compact('tradelicenserenewal'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function TradeLicenseRenewalUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Trade License Renewal'))
        {
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $tradelicenserenewal = TradeLicenseRenewal::findOrFail($id);
            $tradelicenserenewal->status = $request->status;
            $tradelicenserenewal->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function TradeLicenseRenewalUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Trade License Renewal'))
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
                    
                    // Encrypt
                    // $path = $file->store("tradelicense_renewal/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "tradelicense_renewal/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("tradelicense_renewal/{$clientId}/certificate_upload", $originalName, 'public');
                    
                    $existingFiles[] = $path;
                }
            }
        
            $tradelicenserenewal->certificate_upload = json_encode($existingFiles);
            $tradelicenserenewal->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function TradeLicenseRenewalDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Trade License Renewal'))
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
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    
    
    
    
    //Business Setup - Company Account Mainland
    /*
    public function CompanyBankAccountMainland()
    {
        if (auth()->guard('employee')->user()->can('Manage Company Bank Account Mainland'))
        {
            $data = CompanyBankAccountMainland::all();
            
            return view('employee.businesssetup.companybankaccountmainland.index', compact('data'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    */
    
    public function CompanyBankAccountMainland()
    {
        if (auth()->guard('employee')->user()->can('Manage Company Bank Account Mainland')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Manually assigned clients
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients from same department employees
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients assigned via assign_staff
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All assigned clients (to any employee)
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Module-based client visibility (Mainland bank account)
            $moduleClientIds = [];
            $mainlandClientIds = CompanyBankAccountMainland::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($mainlandClientIds as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'CompanyBankAccountMainland')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Final merged list
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Fetch records
            $data = CompanyBankAccountMainland::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.businesssetup.companybankaccountmainland.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    
    public function CompanyBankAccountMainlandDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Company Bank Account Mainland'))
        {
            // Fetch the CompanyBankAccountMainland and associated Client data
            $companybankaccountmainland = CompanyBankAccountMainland::with('client')->findOrFail($id);
            
            // Return the client details view with the fetched data
            return view('employee.businesssetup.companybankaccountmainland.show', compact('companybankaccountmainland'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function CompanyBankAccountMainlandUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Company Bank Account Mainland'))
        {
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $companybankaccountmainland = CompanyBankAccountMainland::findOrFail($id);
            $companybankaccountmainland->status = $request->status;
            $companybankaccountmainland->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function CompanyBankAccountMainlandUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Company Bank Account Mainland'))
        {
            $request->validate([
                'certificate_upload' => 'required|array',
                'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
            ]);
        
            $companybankaccountmainland = CompanyBankAccountMainland::findOrFail($id);
            $clientId = $companybankaccountmainland->client_id;
            
            // dd($clientId);
            
            $existingFiles = json_decode($companybankaccountmainland->certificate_upload, true) ?? [];
        
            if ($request->hasFile('certificate_upload')) {
                foreach ($request->file('certificate_upload') as $file) {
                    
                    // Encrypt
                    // $path = $file->store("company_bankaccount_mainland/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "company_bankaccount_mainland/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("company_bankaccount_mainland/{$clientId}/certificate_upload", $originalName, 'public');
                    
                    $existingFiles[] = $path;
                }
            }
        
            $companybankaccountmainland->certificate_upload = json_encode($existingFiles);
            $companybankaccountmainland->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function CompanyBankAccountMainlandDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Company Bank Account Mainland'))
        {
            $request->validate([
                'file' => 'required',
            ]);
        
            $companybankaccountmainland = CompanyBankAccountMainland::findOrFail($id);
            $files = json_decode($companybankaccountmainland->certificate_upload, true) ?? [];
        
            if (($key = array_search($request->file, $files)) !== false) {
                \Storage::disk('public')->delete($request->file);
                unset($files[$key]);
                $companybankaccountmainland->certificate_upload = json_encode(array_values($files)); // reindex array
                $companybankaccountmainland->save();
            }
        
            return back()->with('success', 'Certificate deleted successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    
    
    
    
    
    //Business Setup - Company Account FreeZone
    /*
    public function CompanyBankAccountFreezone()
    {
        if (auth()->guard('employee')->user()->can('Manage Company Bank Account Freezone'))
        {
            $data = CompanyBankAccountFreezone::all();
            
            return view('employee.businesssetup.companybankaccountfreezone.index', compact('data'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    */
    
    public function CompanyBankAccountFreezone()
    {
        if (auth()->guard('employee')->user()->can('Manage Company Bank Account Freezone')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Manually assigned clients
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients from employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients assigned via assign_staff
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All assigned clients
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Module-based client visibility
            $moduleClientIds = [];
            $freezoneClientIds = CompanyBankAccountFreezone::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($freezoneClientIds as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'CompanyBankAccountFreezone')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Merge all client IDs
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Fetch data
            $data = CompanyBankAccountFreezone::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.businesssetup.companybankaccountfreezone.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    
    public function CompanyBankAccountFreezoneDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Company Bank Account Freezone'))
        {
            // Fetch the CompanyBankAccountFreezone and associated Client data
            $companybankaccountfreezone = CompanyBankAccountFreezone::with('client')->findOrFail($id);
            
            // Return the client details view with the fetched data
            return view('employee.businesssetup.companybankaccountfreezone.show', compact('companybankaccountfreezone'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function CompanyBankAccountFreezoneUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Company Bank Account Freezone'))
        {
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $companybankaccountfreezone = CompanyBankAccountFreezone::findOrFail($id);
            $companybankaccountfreezone->status = $request->status;
            $companybankaccountfreezone->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function CompanyBankAccountFreezoneUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Company Bank Account Freezone'))
        {
            $request->validate([
                'certificate_upload' => 'required|array',
                'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
            ]);
        
            $companybankaccountfreezone = CompanyBankAccountFreezone::findOrFail($id);
            $clientId = $companybankaccountfreezone->client_id;
            
            // dd($clientId);
            
            $existingFiles = json_decode($companybankaccountfreezone->certificate_upload, true) ?? [];
        
            if ($request->hasFile('certificate_upload')) {
                foreach ($request->file('certificate_upload') as $file) {
                    
                    // Encrypt
                    // $path = $file->store("company_bankaccount_freezone/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "company_bankaccount_freezone/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("company_bankaccount_freezone/{$clientId}/certificate_upload", $originalName, 'public');
                    
                    $existingFiles[] = $path;
                }
            }
        
            $companybankaccountfreezone->certificate_upload = json_encode($existingFiles);
            $companybankaccountfreezone->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function CompanyBankAccountFreezoneDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Company Bank Account Freezone'))
        {
            $request->validate([
                'file' => 'required',
            ]);
        
            $companybankaccountfreezone = CompanyBankAccountFreezone::findOrFail($id);
            $files = json_decode($companybankaccountfreezone->certificate_upload, true) ?? [];
        
            if (($key = array_search($request->file, $files)) !== false) {
                \Storage::disk('public')->delete($request->file);
                unset($files[$key]);
                $companybankaccountfreezone->certificate_upload = json_encode(array_values($files)); // reindex array
                $companybankaccountfreezone->save();
            }
        
            return back()->with('success', 'Certificate deleted successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    
    
    
    
    //Business Setup - Visa Application
    /*public function VisaApplication()
    {
        if (auth()->guard('employee')->user()->can('Manage Visa Application'))
        {
            $data = VisaApplication::all();
            
            return view('employee.businesssetup.visaapplication.index', compact('data'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }*/
    
    public function VisaApplication()
    {
        if (auth()->guard('employee')->user()->can('Manage Visa Application')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Manually assigned clients
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients from employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients assigned via assign_staff
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All manually assigned clients
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Module-based visibility
            $moduleClientIds = [];
            $visaClientIds = VisaApplication::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($visaClientIds as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'VisaApplication')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Final visible client list
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Fetch final data
            $data = VisaApplication::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.businesssetup.visaapplication.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    
    public function VisaApplicationDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Visa Application'))
        {
            // Fetch the VisaApplication and associated Client data
            $visaapplication = VisaApplication::with('client')->findOrFail($id);
            
            // Return the client details view with the fetched data
            return view('employee.businesssetup.visaapplication.show', compact('visaapplication'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function VisaApplicationUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Visa Application'))
        {
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $visaapplication = VisaApplication::findOrFail($id);
            $visaapplication->status = $request->status;
            $visaapplication->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function VisaApplicationUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Visa Application'))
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
                    
                    // Encrypt
                    // $path = $file->store("visa_application/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "visa_application/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("visa_application/{$clientId}/certificate_upload", $originalName, 'public');
                    
                    $existingFiles[] = $path;
                }
            }
        
            $visaapplication->certificate_upload = json_encode($existingFiles);
            $visaapplication->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    public function VisaApplicationDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Visa Application'))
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
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    // Book Keeping - Backlog
    public function BookKeepingbacklog()
    {
       
        if (auth()->guard('employee')->user()->can('Manage Book Keeping Backlog')) {
            
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Clients manually assigned to current employee
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients managed by this employee
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All manually assigned clients
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Clients from BookKeeping model
            $moduleClientIds = [];
            $goamlClientIds = BookKeepingBacklog::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($goamlClientIds as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'BookKeeping')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Final allowed client IDs
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Final Data
            $data = BookKeepingBacklog::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.bookkeeping.backlog.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BookKeepingbacklogDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Book Keeping Backlog'))
        {
            // Fetch the Audit and associated Client data
            $backlog = BookKeepingBacklog::with('client')->findOrFail($id);
            
            // Return the client details view with the fetched data
            return view('employee.bookkeeping.backlog.show', compact('backlog'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BookKeepingbacklogUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Book Keeping Backlog'))
        {
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $backlog = BookKeepingBacklog::findOrFail($id);
            $backlog->status = $request->status;
            $backlog->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BookKeepingbacklogUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Book Keeping Backlog'))
        {
            $request->validate([
                'certificate_upload' => 'required|array',
                'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
            ]);
        
            $backlog = BookKeepingBacklog::findOrFail($id);
            $clientId = $backlog->client_id;
            
            // dd($clientId);
            
            $existingFiles = json_decode($backlog->certificate_upload, true) ?? [];
        
            if ($request->hasFile('certificate_upload')) {
                foreach ($request->file('certificate_upload') as $file) {
                    
                    // Encrypt
                    // $path = $file->store("audit/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "bookkeeping_backlog/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("bookkeeping_backlog/{$clientId}/certificate_upload", $originalName, 'public');
                    
                    $existingFiles[] = $path;
                }
            }
        
            $backlog->certificate_upload = json_encode($existingFiles);
            $backlog->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BookKeepingbacklogDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Book Keeping Backlog'))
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
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    // Book Keeping - Services
    public function BookKeepingservices()
    {
        if (auth()->guard('employee')->user()->can('Manage Book Keeping Regular')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Clients manually assigned to current employee
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients managed by this employee
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All manually assigned clients
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Clients from BookKeeping model
            $moduleClientIds = [];
            $goamlClientIds = BookKeepingService::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($goamlClientIds as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'BookKeeping')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Final allowed client IDs
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Final Data
            $data = BookKeepingService::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.bookkeeping.services.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BookKeepingservicesDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Book Keeping Regular'))
        {
            // Fetch the Audit and associated Client data
            $services = BookKeepingService::with('client')->findOrFail($id);
            
            // Return the client details view with the fetched data
            return view('employee.bookkeeping.services.show', compact('services'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BookKeepingservicesUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Book Keeping Regular'))
        {
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $services = BookKeepingService::findOrFail($id);
            $services->status = $request->status;
            $services->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BookKeepingservicesUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Book Keeping Regular'))
        {
            $request->validate([
                'certificate_upload' => 'required|array',
                'certificate_upload.*' => 'file|required|mimes:pdf,jpg,jpeg,png,xls,xlsx,csv,doc,docx,txt|max:2048',
            ]);
        
            $services = BookKeepingService::findOrFail($id);
            $clientId = $services->client_id;
            
            // dd($clientId);
            
            $existingFiles = json_decode($services->certificate_upload, true) ?? [];
        
            if ($request->hasFile('certificate_upload')) {
                foreach ($request->file('certificate_upload') as $file) {
                    
                    // Encrypt
                    // $path = $file->store("audit/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "bookkeeping_service/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("bookkeeping_service/{$clientId}/certificate_upload", $originalName, 'public');
                    
                    $existingFiles[] = $path;
                }
            }
        
            $services->certificate_upload = json_encode($existingFiles);
            $services->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BookKeepingservicesDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Book Keeping Regular'))
        {
        $request->validate([
            'file' => 'required',
        ]);
    
        $services = BookKeepingService::findOrFail($id);
        $files = json_decode($services->certificate_upload, true) ?? [];
    
        if (($key = array_search($request->file, $files)) !== false) {
            \Storage::disk('public')->delete($request->file);
            unset($files[$key]);
            $services->certificate_upload = json_encode(array_values($files)); // reindex array
            $services->save();
        }
    
        return back()->with('success', 'Certificate deleted successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    // Book Keeping - VAT Filing
    public function BookKeepingVATFiling()
    {
        if (auth()->guard('employee')->user()->can('Manage Book Keeping VAT Filing')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Clients manually assigned to current employee
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients managed by this employee
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All manually assigned clients
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Clients from BookKeeping model
            $moduleClientIds = [];
            $goamlClientIds = BookKeepingVatfiling::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($goamlClientIds as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'BookKeeping')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Final allowed client IDs
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Final Data
            $data = BookKeepingVatfiling::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.bookkeeping.vatfiling.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BookKeepingVATFilingDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Book Keeping VAT Filing'))
        {
            // Fetch the Audit and associated Client data
            $vatfiling = BookKeepingVatfiling::with('client')->findOrFail($id);
            
            // Return the client details view with the fetched data
            return view('employee.bookkeeping.vatfiling.show', compact('vatfiling'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BookKeepingVATFilingUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Book Keeping VAT Filing'))
        {
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $vatfiling = BookKeepingVatfiling::findOrFail($id);
            $vatfiling->status = $request->status;
            $vatfiling->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BookKeepingVATFilingUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Book Keeping VAT Filing'))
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
                    
                    // Encrypt
                    // $path = $file->store("audit/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "bookkeeping_vatfiling/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("bookkeeping_vatfiling/{$clientId}/certificate_upload", $originalName, 'public');
                    
                    $existingFiles[] = $path;
                }
            }
        
            $vatfiling->certificate_upload = json_encode($existingFiles);
            $vatfiling->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BookKeepingVATFilingDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Book Keeping VAT Filing'))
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
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    // Book Keeping - CT Filing
    public function BookKeepingCTFiling()
    {
        if (auth()->guard('employee')->user()->can('Manage Book Keeping CT Filing')) {
            $currentEmployee = Auth::guard('employee')->user();
            $accessibleDepartments = json_decode($currentEmployee->accessible_departments ?? '[]');
    
            // STEP 1: Clients manually assigned to current employee
            $ownClientIds = json_decode($currentEmployee->client_id ?? '[]');
    
            // STEP 2: Clients assigned to employees in accessible departments
            $employeeIds = Employee::whereIn('department_id', $accessibleDepartments)->pluck('id');
            $departmentClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $employeeIds)->pluck('client_id')
            );
    
            // STEP 3: Clients managed by this employee
            $managedEmployeeIds = Employee::whereJsonContains('assign_staff', (string)$currentEmployee->id)->pluck('id');
            $managedClientIds = $this->decodeValidJsonArray(
                Employee::whereIn('id', $managedEmployeeIds)->pluck('client_id')
            );
    
            // STEP 4: All manually assigned clients
            $allAssignedClientIds = $this->decodeValidJsonArray(Employee::pluck('client_id'));
    
            // STEP 5: Clients from BookKeeping model
            $moduleClientIds = [];
            $goamlClientIds = BookKeepingCtfiling::select('client_id')->distinct()->pluck('client_id')->toArray();
    
            foreach ($goamlClientIds as $clientId) {
                $isAssigned = in_array($clientId, $allAssignedClientIds);
                $isDeptAllowed = ModuleDepartmentAccess::where('module_name', 'BookKeeping')
                    ->whereIn('department_id', $accessibleDepartments)
                    ->exists();
    
                if (!$isAssigned || $isDeptAllowed) {
                    $moduleClientIds[] = $clientId;
                }
            }
    
            // Final allowed client IDs
            $allClientIds = collect($ownClientIds)
                ->merge($departmentClientIds)
                ->merge($managedClientIds)
                ->merge($moduleClientIds)
                ->unique()
                ->values()
                ->toArray();
    
            // Final Data
            $data = BookKeepingCtfiling::whereIn('client_id', $allClientIds)->get();
    
            return view('employee.bookkeeping.ctfiling.index', compact('data'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BookKeepingCTFilingDetails($id)
    {
        if (auth()->guard('employee')->user()->can('Show Book Keeping CT Filing'))
        {
            // Fetch the Audit and associated Client data
            $ctfiling = BookKeepingCtfiling::with('client')->findOrFail($id);
            
            // Return the client details view with the fetched data
            return view('employee.bookkeeping.ctfiling.show', compact('ctfiling'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BookKeepingCTFilingUpdateStatus(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Book Keeping CT Filing'))
        {
            $request->validate([
                'status' => 'required|string',
            ]);
        
            $ctfiling = BookKeepingCtfiling::findOrFail($id);
            $ctfiling->status = $request->status;
            $ctfiling->save();
        
            return back()->with('success', 'Status updated successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BookKeepingCTFilingUploadCertificate(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Edit Book Keeping CT Filing'))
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
                    
                    // Encrypt
                    // $path = $file->store("audit/{$clientId}/certificate_upload", 'public');
                    
                    // Original file name
                    $originalName = $file->getClientOriginalName();
                    $path = "bookkeeping_ctfiling/{$clientId}/certificate_upload/{$originalName}";
                    $file->storeAs("bookkeeping_ctfiling/{$clientId}/certificate_upload", $originalName, 'public');
                    
                    $existingFiles[] = $path;
                }
            }
        
            $ctfiling->certificate_upload = json_encode($existingFiles);
            $ctfiling->save();
        
            return back()->with('success', 'Certificate(s) uploaded successfully.');
        }
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function BookKeepingCTFilingDeleteCertificateFile(Request $request, $id)
    {
        if (auth()->guard('employee')->user()->can('Delete Book Keeping CT Filing'))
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
        else
        {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    
    
}
