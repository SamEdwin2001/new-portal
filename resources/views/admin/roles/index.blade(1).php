@include('layouts.admin.header')




<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Manage Roles</h4>
                <a href="{{ route('admin.roles.create') }}" class="btn btn-sm" style="background-color: #FEDF06;">+ Create Role</a>
            </div>
            <div class="card-body" style="overflow-x:auto;">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ROLE</th>
                            <th>PERMISSIONS</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $role)
                            <tr>
                                <td class="align-middle">{{ $role->name }}</td>
                                <td class="permission-td">
                                    @foreach($role->permissions as $permission)
                                    <?php /* <span class="badge bg-success" style="margin: 2px;">{{ ucwords(str_replace(['-', '_'], ' ', $permission->name)) }}</span> */ ?>
                                        <span class="badge" style="background-color: #FEDF06; color: #000; margin: 2px;">{{ ucwords(str_replace(['-', '_'], ' ', $permission->name)) }}</span>
                                    @endforeach
                                </td>
                                <td class="align-middle">
                                    <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-sm btn-info">
                                      
<i class="fa-solid fa-pen-to-square text-white"></i>
                                    </a>
                                    <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure to delete this role?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger mt-2">
<i class="fa-solid fa-trash-can"></i> </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@include('layouts.admin.footer')


<style>
    .badge {
        font-size: 13px;
        padding: 8px 12px;
        border-radius: 20px;
    }
</style>
