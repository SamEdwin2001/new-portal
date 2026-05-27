@include('layouts.admin.header')

<div class="container mt-4">
    <h4>Create New Role</h4>

    <form method="POST" action="{{ route('admin.roles.store') }}">
        @csrf

        <div class="mb-3">
            <label for="name">Name</label>
            <input type="text" name="name" placeholder="Enter Role Name" class="form-control" required>
        </div>

        <h5 class="mt-4">Assign Permission to Roles</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th><input type="checkbox" onclick="toggleAll(this)"></th>
                    <th>Module</th>
                    <th colspan="4">Permissions</th>
                </tr>
            </thead>
            <tbody>
               
               @foreach ($grouped as $module => $actions)
                    <tr>
                        <td><input type="checkbox" onclick="toggleModule(this)"></td>
                        <td>{{ $module }}</td>
                        <td><input type="checkbox" name="permissions[]" value="{{ $actions['Manage'] ?? '' }}" {{ isset($actions['Manage']) ? '' : 'disabled' }}> Manage</td>
                        <td><input type="checkbox" name="permissions[]" value="{{ $actions['Create'] ?? '' }}" {{ isset($actions['Create']) ? '' : 'disabled' }}> Create</td>
                        <td><input type="checkbox" name="permissions[]" value="{{ $actions['Edit'] ?? '' }}" {{ isset($actions['Edit']) ? '' : 'disabled' }}> Edit</td>
                        <td><input type="checkbox" name="permissions[]" value="{{ $actions['Delete'] ?? '' }}" {{ isset($actions['Delete']) ? '' : 'disabled' }}> Delete</td>
                        <td><input type="checkbox" name="permissions[]" value="{{ $actions['Show'] ?? '' }}" {{ isset($actions['Show']) ? '' : 'disabled' }}> Show</td>
                    </tr>
                @endforeach

            </tbody>
        </table>

        <button class="btn btn-warning">Create Role</button>
    </form>
</div>

@include('layouts.admin.footer')

<script>
    function toggleAll(source) {
        checkboxes = document.querySelectorAll('input[type="checkbox"]');
        for (let i = 0; i < checkboxes.length; i++) {
            if (!checkboxes[i].disabled) {
                checkboxes[i].checked = source.checked;
            }
        }
    }

    function toggleModule(rowCheckbox) {
        const row = rowCheckbox.closest('tr');
        const checkboxes = row.querySelectorAll('input[type="checkbox"]');
        checkboxes.forEach((box, index) => {
            if (index !== 0 && !box.disabled) {
                box.checked = rowCheckbox.checked;
            }
        });
    }
</script>
