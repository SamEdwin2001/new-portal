@include('layouts.admin.header')




<div class="row"  style="margin:15px">
    <div class="col-xl-12">
        <div class="card" style="border-radius: 16px;">
            <div class="card-header d-flex justify-content-between align-items-center" style="border-radius: 16px 16px 0px 0px;">
                <h4 class="card-title mb-0">Manage Roles</h4>
                <a href="{{ route('admin.roles.create') }}" class="btn btn-sm" style="background-color: #FEDF06;">+ Create Role</a>
            </div>
            <div class="card-body" style="overflow-x:auto;padding:0px">
                <table class="table table-bordered">
                    <thead  style="background: #f8f9fa;">
                        
                        <tr>
                            
                            <th style="width:18%">ROLE</th>
                            <th>PERMISSIONS</th>
                            <th style="width:14%">ACTION</th>
                            
                        </tr>
                        </div>
                    </thead>
                    <tbody>
                        @foreach($roles as $role)
                            <tr>
                                <td class="align-middle">{{ $role->name }}</td>
                                <td class="permission-td">
                                   <div class="overflowdiv"> @foreach($role->permissions as $permission)
                                    <?php /* <span class="badge bg-success" style="margin: 2px;">{{ ucwords(str_replace(['-', '_'], ' ', $permission->name)) }}</span> */ ?>
                                        <span class="badge" style="background-color: #FEDF06; color: #000; margin: 4px; margin-bottom:10px;font-weight: 600;">{{ ucwords(str_replace(['-', '_'], ' ', $permission->name)) }}</span>
                                    @endforeach</div>
                                </td>
                                <td class="align-middle">
                                    <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-sm  ms-3" style="background-color:#FEDF06;">
                                      
<i class="fa-solid fa-pen-to-square text-dark "></i>
                                    </a>
                                    <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure to delete this role?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm" style="background-color:red;color:white">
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
    .overflowdiv{
        height: 200px;
        overflow: auto;
    }
    
    /* Target the scrollbar inside .overflowdiv */
.overflowdiv::-webkit-scrollbar {
  width: 3px;           /* reduce scrollbar width */
}

.overflowdiv::-webkit-scrollbar-track {
  background: #f1f1f1;  /* optional: track background */
}

.overflowdiv::-webkit-scrollbar-thumb {
  background: #e6b800;      /* scrollbar color */
  border-radius: 4px;    /* round edges */
}

.overflowdiv::-webkit-scrollbar-thumb:hover {
  background: #cc9900;      /* on hover */
}


  .badge {
    -webkit-box-shadow: 0 0 0 0 !important;
    box-shadow: 0 0 0 0 !important;
}

.card-title::before {
    content: "";
    position: absolute;
    top: 0;
    bottom: 0;
    left: 0;
    right: auto;
    border-left: 2px solid #3f87fd;
    border-bottom: 0;
    margin-left: -1.25rem;
    display: none;
}

</style>
