@include('layouts.employee.header')

<div class="container mt-4">
    <h4>Create Employee</h4>
    <form method="POST" action="{{ route('employee.employees.store') }}">
        @csrf
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            
            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="passwordField" class="form-control" required>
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
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="client_id" class="form-label">Assign Clients</label>
                <select name="client_id[]" id="client_id" class="form-control" multiple>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->name }}</option>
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
                        <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
    
            <div class="mb-3">
                <label for="department_id" class="form-label">Department</label>
                <select name="department_id" class="form-control" required>
                    <option value="">Select Department</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            */
            ?>
            
            <div class="col-md-6 mb-3">
                <label for="department_id">Department</label>
                <select name="department_id" id="department_id" class="form-control" required>
                    <option value="">-- Select Department --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Assign Staff (filtered by department)</label>
                <select name="assign_staff[]" id="assign_staff" class="form-control" multiple>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" data-department="{{ $emp->department_id }}">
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
                        <option value="{{ $desig->id }}">{{ $desig->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div class="mt-4">
            <button class="btn btn-success">Create</button>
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
    
    
    document.addEventListener('DOMContentLoaded', function () {
        const departmentSelect = document.getElementById('department_id');
        const staffSelect = document.getElementById('assign_staff');
    
        // Store original employee list
        const originalOptions = @json($employees->map(function($emp) {
            return [
                'value' => $emp->id,
                'label' => $emp->name,
                'department_id' => $emp->department_id
            ];
        }));
    
        // Initialize Choices
        const choices = new Choices(staffSelect, {
            removeItemButton: true,
            searchEnabled: true,
            itemSelectText: '',
            placeholder: true,
            placeholderValue: 'Select Staff',
            shouldSort: false
        });
    
        // Filter staff by selected department
        function filterStaffByDepartment() {
            const selectedDept = departmentSelect.value;
    
            // Clear existing selected and choices
            choices.clearChoices();     // clear list
            // choices.removeActiveItems(); // clear selected tags
    
            // Filter by department
            const filtered = originalOptions.filter(opt => opt.department_id == selectedDept);
    
            // Load filtered employees
            choices.setChoices(filtered, 'value', 'label', true);
        }
    
        // Department change event
        departmentSelect.addEventListener('change', filterStaffByDepartment);
    
        // Run once on load
        filterStaffByDepartment();
    });
    
</script>

