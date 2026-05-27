@include('layouts.employee.header')

<div class="container mt-4">
    <h4>Edit Employee</h4>
    <form method="POST" action="{{ route('employee.employees.update', $employee->id) }}">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Name</label>
                <input type="text" name="name" value="{{ $employee->name }}" class="form-control" required>
            </div>
            
            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" value="{{ $employee->email }}" class="form-control" required>
            </div>
        </div>
        
        <?php
        /*
        <div class="mb-3">
            <label>Old Password (hashed)</label>
            <input type="text" class="form-control" value="{{ $employee->password }}" readonly>
        </div>
        */
        ?>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>New Password (leave blank to keep existing)</label>
                <div class="input-group">
                    <input type="password" name="password" id="passwordField" class="form-control">
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                        <i class="fa fa-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>
            
            <div class="col-md-6 mb-3">
                <label for="role" class="form-label">Role</label>
                <select name="role" id="role" class="form-control" required>
                    <option value="">Select Role</option> <!-- Default option -->
            
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}"
                            {{ (isset($employee) && $employee->hasRole($role->name)) ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        
        @php
            $selectedClients = json_decode($employee->client_id, true) ?? [];
        @endphp
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="client_id" class="form-label">Assign Clients</label>
                <select name="client_id[]" id="client_id" class="form-control" multiple>
                    <option value="">Select Assign Clients</option> <!-- Default option -->
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ in_array($client->id, $selectedClients) ? 'selected' : '' }}>
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <?php
            /*
            <div class="mb-3">
                <label>Assign Staff</label>
                <select name="assign_staff[]" class="form-control" multiple>
                    <option value="">-- Select Employee --</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ in_array($emp->id, $selectedStaff) ? 'selected' : '' }}>
                            {{ $emp->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            */
            ?>
            
            <div class="col-md-6 mb-3">
                <label for="department_id" class="form-label">Department</label>
                <select name="department_id" id="department_id" class="form-control" required>
                    <option value="">Select Department</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ $employee->department_id == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        
        @php
            $selectedStaff = json_decode($employee->assign_staff, true) ?? [];
        @endphp
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Assign Staff</label>
                <select name="assign_staff[]" id="assign_staff" class="form-control" multiple>
                    <option value="">Select Assign Staff</option> <!-- Default option -->
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" 
                                data-department="{{ $emp->department_id }}"
                                {{ in_array($emp->id, $selectedStaff) ? 'selected' : '' }}>
                            {{ $emp->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-6 mb-3">
                <label for="designation_id" class="form-label">Designation</label>
                <select name="designation_id" class="form-control" required>
                    <option value="">Select Designation</option>
                    @foreach($designations as $desig)
                        <option value="{{ $desig->id }}" {{ $employee->designation_id == $desig->id ? 'selected' : '' }}>
                            {{ $desig->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-warning">Update</button>
            <a href="{{ route('employee.employees') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

@include('layouts.employee.footer')

<script>
    function togglePassword() {
        const field = document.getElementById("passwordField");
        const icon = document.getElementById("toggleIcon");
        if (field.type === "password") {
            field.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            field.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }
</script>



<!-- Initialize Select2 inside Modal -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var multipleSelect = new Choices('#client_id', {
            removeItemButton: true,
            searchEnabled: true,
            itemSelectText: '',
            placeholder: true,
            placeholderValue: 'Select Clients'
        });
    });
    
    document.addEventListener('DOMContentLoaded', function () {
        var multipleSelect = new Choices('#accessible_departments', {
            removeItemButton: true,
            searchEnabled: true,
            itemSelectText: '',
            placeholder: true,
            placeholderValue: 'Select Departments'
        });
    });
   
    /*
    // Departments wise assign_staff data showing
    
    document.addEventListener('DOMContentLoaded', function () {
        const departmentSelect = document.getElementById('department_id');
    
        const selectedStaff = @json($selectedStaff).map(id => parseInt(id)); // convert to int
    
        const originalOptions = @json($employees->map(function($emp) {
            return [
                'value' => $emp->id,
                'label' => $emp->name,
                'department' => $emp->department_id
            ];
        }));
    
        const staffSelect = document.getElementById('assign_staff');
    
        const choices = new Choices(staffSelect, {
            removeItemButton: true,
            searchEnabled: true,
            itemSelectText: '',
            placeholderValue: 'Select Staff',
            shouldSort: false
        });
    
        function filterStaffByDepartment() {
            const selectedDept = departmentSelect.value;
    
            const filteredChoices = originalOptions
                .filter((opt, index, self) =>
                    (opt.department == selectedDept || selectedStaff.includes(opt.value)) &&
                    self.findIndex(o => o.value === opt.value) === index // remove duplicates
                )
                .map(opt => ({
                    value: opt.value,
                    label: opt.label,
                    selected: selectedStaff.includes(opt.value)
                }));
    
            choices.removeActiveItems();
            choices.clearChoices();
            choices.setChoices(filteredChoices, 'value', 'label', true);
        }
    
        departmentSelect.addEventListener('change', filterStaffByDepartment);
    
        filterStaffByDepartment();
    });
    */
    
    
    document.addEventListener('DOMContentLoaded', function () {
        const departmentSelect = document.getElementById('department_id');
        const staffSelect = document.getElementById('assign_staff');
    
        // Convert selected staff IDs to integers
        let selectedStaff = @json($selectedStaff).map(id => parseInt(id));
    
        const originalOptions = @json($employees->map(function($emp) {
            return [
                'value' => (int) $emp->id,
                'label' => $emp->name,
                'department' => (int) $emp->department_id
            ];
        }));
    
        // Initialize Choices.js
        const choices = new Choices(staffSelect, {
            removeItemButton: true,
            searchEnabled: true,
            itemSelectText: '',
            placeholderValue: 'Select Staff',
            shouldSort: false
        });
    
        // Main function to populate staff based on department + selected
        function filterStaffByDepartment() {
            const selectedDept = parseInt(departmentSelect.value);
    
            const filteredChoices = originalOptions
                .filter((opt, index, self) =>
                    (opt.department === selectedDept || selectedStaff.includes(opt.value)) &&
                    self.findIndex(o => o.value === opt.value) === index // prevent duplicates
                )
                .map(opt => ({
                    value: opt.value,
                    label: opt.label,
                    selected: selectedStaff.includes(opt.value)
                }));
    
            // Re-render choices without removing existing selections
            choices.removeActiveItems();
            choices.clearChoices();
            choices.setChoices(filteredChoices, 'value', 'label', true);
        }
    
        // Update selectedStaff list when user selects manually
        staffSelect.addEventListener('change', function () {
            selectedStaff = choices.getValue(true).map(v => parseInt(v));
        });
    
        // React to department change
        departmentSelect.addEventListener('change', function () {
            filterStaffByDepartment();
        });
    
        // First load
        filterStaffByDepartment();
    });
</script>