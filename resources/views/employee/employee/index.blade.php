@include('layouts.employee.header')

<div class="row" style="margin:15px">
    <div class="col-xl-12">
       <div class="card" style="border-radius: 16px;"> 
           <div class="card-header d-flex justify-content-between align-items-center" style="border-radius: 16px 16px 0px 0px;">
                <h4 class="card-title mb-0">Employee List</h4>
                <a href="{{ route('employee.employees.create') }}" class="btn btn-sm btn-warning">+ Create</a>
            </div>

            <div class="card-body" style="overflow-x:auto;">
                <table id="employeeTable" class="table display nowrap table-bordered" style="width:100%">
                    <thead  style="background: #f8f9fa;">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Assign Clients</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employee as $employees)
                            <tr>
                                <td>{{ $employees->name ?? '-' }}</td>
                                <td>{{ $employees->email ?? '-' }}</td>
                                <td>
                                    {{ $employees->getRoleNames()->join(', ') ?? '-' }}
                                </td>
                                <td>
                                    @php
                                        $clientIds = json_decode($employees->client_id, true) ?? [];
                                        $assignedClients = collect($clientIds)->map(fn($id) => $clients[$id] ?? null)->filter()->implode(', ');
                                    @endphp
                                
                                    {{ $assignedClients ?: '-' }}
                                </td>

                                <td  class="d-flex gap-3">
                                    <a href="{{ route('employee.employees.edit', $employees->id) }}" class="btn btn-sm " style="background: #FEDF06;">Edit</a>
                                    <form action="{{ route('employee.employees.delete', $employees->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this employee?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm text-white" style="background:red">Delete</button>
                                    </form>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div> <!-- end card-body-->
        </div> <!-- end card-->
    </div>
</div>

@include('layouts.employee.footer')

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css">

<!-- jQuery and DataTables JS -->
<!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<!--<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>-->
<!--<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>-->

<!-- DataTable Initialization Script -->
<script>
    $(document).ready(function () {
        $('#employeeTable').DataTable({
            responsive: true,
            scrollX: true,
            autoWidth: false,
            lengthChange: true,
            pageLength: 10
        });
    });
</script>


<style>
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