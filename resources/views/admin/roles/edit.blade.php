@include('layouts.admin.header')

<div class="container mt-4">
    <h4>Edit Role: {{ $role->name }}</h4>

    <form method="POST" action="{{ route('admin.roles.update', $role->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Role Name</label>
            <input type="text" name="name" id="name" value="{{ $role->name }}" class="form-control" required>
        </div>

        <div class="edittable">
            

            <div class="table-responsive">
                <label class="form-label">Assign Permission to Roles</label>
                <hr style="margin:0px">
               <div style="padding: 16px 16px;">  <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th><input type="checkbox" onclick="toggleAll(this)"></th>
                            <th>MODULE</th>
                            <th>Manage</th>
                            <th>Create</th>
                            <th>Edit</th>
                            <th>Delete</th>
                            <th>Show</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($grouped as $module => $actions)
                            <tr style="background:white">
                                <td><input type="checkbox" onclick="toggleModule(this)"></td>
                                <td>{{ $module }}</td>

                                <td><input type="checkbox" name="permissions[]" value="{{ $actions['Manage'] ?? '' }}"
                                    {{ in_array($actions['Manage'] ?? '', $rolePermissions) ? 'checked' : '' }}
                                    {{ isset($actions['Manage']) ? '' : 'disabled' }}> Manage</td>

                                <td><input type="checkbox" name="permissions[]" value="{{ $actions['Create'] ?? '' }}"
                                    {{ in_array($actions['Create'] ?? '', $rolePermissions) ? 'checked' : '' }}
                                    {{ isset($actions['Create']) ? '' : 'disabled' }}> Create</td>

                                <td><input type="checkbox" name="permissions[]" value="{{ $actions['Edit'] ?? '' }}"
                                    {{ in_array($actions['Edit'] ?? '', $rolePermissions) ? 'checked' : '' }}
                                    {{ isset($actions['Edit']) ? '' : 'disabled' }}> Edit</td>

                                <td><input type="checkbox" name="permissions[]" value="{{ $actions['Delete'] ?? '' }}"
                                    {{ in_array($actions['Delete'] ?? '', $rolePermissions) ? 'checked' : '' }}
                                    {{ isset($actions['Delete']) ? '' : 'disabled' }}> Delete</td>

                                <td><input type="checkbox" name="permissions[]" value="{{ $actions['Show'] ?? '' }}"
                                    {{ in_array($actions['Show'] ?? '', $rolePermissions) ? 'checked' : '' }}
                                    {{ isset($actions['Show']) ? '' : 'disabled' }}> Show</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </div>

       <div class="btndiv">
            <button class="btn" style="background:#FEDF06">Update</button>
        <a href="{{ route('admin.roles.index') }}" class="btn text-white" style="background:#6c757d;margin-left: 25px;">Back</a>
       </div>
    </form>
</div>

<script>
    function toggleModule(moduleCheckbox) {
        let row = moduleCheckbox.closest('tr');
        row.querySelectorAll('input[type="checkbox"]').forEach(cb => {
            if (cb !== moduleCheckbox && !cb.disabled) {
                cb.checked = moduleCheckbox.checked;
            }
        });
    }

    function toggleAll(headerCheckbox) {
        document.querySelectorAll('tbody tr').forEach(row => {
            let moduleCheckbox = row.querySelector('td input[type="checkbox"]');
            if (moduleCheckbox) {
                moduleCheckbox.checked = headerCheckbox.checked;
                toggleModule(moduleCheckbox);
            }
        });
    }
</script>

<style>
    .edittable{
    background: white;
    margin: 22px;
    border-radius: 16px;
    padding-bottom:30px;
    }
    
    .edittable label{
        padding: 8px 16px;
       font-weight: 600;
       font-size: 18px;
       padding-bottom: 0px !important;
    }
    
    .btndiv{
     position: relative;
    bottom: 74px;
    left: 80%;
    }
</style>

@include('layouts.admin.footer')
