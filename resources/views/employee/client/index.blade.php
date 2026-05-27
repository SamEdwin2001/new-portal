@include('layouts.employee.header')

<div class="row" style="margin:15px">
    <div class="col-xl-12">
        <div class="card" style="border-radius: 16px;"> 
 <div class="card-header d-flex justify-content-between align-items-center" style="border-radius: 16px 16px 0px 0px;">
                <h4 class="card-title mb-0">Client List</h4>
                <?php /* <a href="#" class="btn btn-sm btn-warning">+ Create</a> */ ?>
            </div>

            <div class="card-body" style="overflow-x:auto;">
                <table id="clientTable" class="table display nowrap table-bordered" style="width:100%">
                    <thead  style="background: #f8f9fa;">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Assign Staff</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($client as $clients)
                            <tr>
                                <td>{{ $clients->name ?? '-' }}</td>
                                <td>{{ $clients->email ?? '-' }}</td>
                                
                                
                                <td>
                                    <?php
                                    /*
                                    
                                    @php
                                        $assignedStaff = \App\Models\Employee::whereJsonContains('client_id', (string) $clients->id)->pluck('name')->join(', ');
                                    @endphp
                                    */
                                    ?>
                                    
                                    <?php
                                    /*
                                    @php
                                        $accessibleDepartments = json_decode(auth()->guard('employee')->user()->accessible_departments ?? '[]');
                                    
                                        $assignedStaff = \App\Models\Employee::whereJsonContains('client_id', (string) $clients->id)
                                            ->when(!empty($accessibleDepartments), function ($query) use ($accessibleDepartments) {
                                                return $query->whereIn('department_id', $accessibleDepartments);
                                            })
                                            ->pluck('name')
                                            ->join(', ');
                                    @endphp
                                    */
                                    ?>
                                    
                                    @php
                                        $accessibleDepartments = json_decode(auth()->guard('employee')->user()->accessible_departments ?? '[]');
                                        $loggedInId = auth()->guard('employee')->id();
                                    
                                        $assignedEmployees = \App\Models\Employee::whereJsonContains('client_id', (string) $clients->id)
                                            ->when(!empty($accessibleDepartments), function ($query) use ($accessibleDepartments) {
                                                return $query->whereIn('department_id', $accessibleDepartments);
                                            })
                                            ->get();
                                    
                                        $assignedStaff = $assignedEmployees->map(function ($emp) use ($loggedInId) {
                                            return $emp->id == $loggedInId ? 'You' : $emp->name;
                                        })->implode(', ');
                                    @endphp


                                    {{ $assignedStaff ?: '-' }}
                                </td>


                                <td>
                                    <?php
                                    /*
                                    <button type="button" class="btn btn-sm btn-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#assignStaffModal"
                                            data-client-id="{{ $clients->id }}"
                                            data-assigned='@json(
                                                \App\Models\Employee::whereJsonContains('client_id', (string) $clients->id)->pluck('id')
                                            )'>
                                        Assign Staff
                                    </button>
                                    */
                                    ?>
                                    
                                    @php
                                        $accessibleDepartments = json_decode(auth()->guard('employee')->user()->accessible_departments ?? '[]');
                                    @endphp
                                    
                                    @if (!empty($accessibleDepartments))
                                        <button type="button" class="btn btn-sm text-white ms-2" style="background:#16A34A"
                                                data-bs-toggle="modal"
                                                data-bs-target="#assignStaffModal"
                                                data-client-id="{{ $clients->id }}"
                                                data-assigned='@json(
                                                    \App\Models\Employee::whereJsonContains('client_id', (string) $clients->id)->pluck('id')
                                                )'>
                                            Assign Staff
                                        </button>
                                    @endif

                                    @if(auth()->guard('employee')->user()->can('Edit Client'))
                                        <a href="{{ route('employee.client.edit', $clients->id) }}" class="btn btn-sm ms-2" style="background:#FEDF06">Edit</a>
                                    @endif
                                    
                                    @if(auth()->guard('employee')->user()->can('Delete Client'))
                                        <form action="{{ route('employee.client.delete', $clients->id) }}" method="POST" class="d-inline " onsubmit="return confirm('Delete this Client?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm  ms-2 text-white" style="background:red">Delete</button>
                                        </form>
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div> <!-- end card-body-->
        </div> <!-- end card-->
    </div>
</div>


<!-- Assign Staff Modal -->
<div class="modal fade" id="assignStaffModal" tabindex="-1" aria-labelledby="assignStaffModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('employee.assign.staff') }}">
        @csrf
        <input type="hidden" name="client_id" id="modal_client_id">

        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign Staff</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label for="employee_id">Select Staff:</label>
                <select name="employee_id[]" id="employee_id" class="form-control" multiple>
                    @foreach($employee as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-warning">Assign</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </form>
  </div>
</div>

<script>
    const assignModal = document.getElementById('assignStaffModal');
    assignModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const clientId = button.getAttribute('data-client-id');
        const assignedIds = JSON.parse(button.getAttribute('data-assigned') || '[]');

        document.getElementById('modal_client_id').value = clientId;

        // Clear and reset selected
        const select = document.getElementById('employee_id');
        for (const option of select.options) {
            option.selected = assignedIds.includes(parseInt(option.value));
        }
    });
</script>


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
        $('#clientTable').DataTable({
            responsive: true,
            scrollX: true,
            autoWidth: false,
            lengthChange: true,
            pageLength: 10
        });
    });
    
    document.addEventListener('DOMContentLoaded', function () {
        var multipleSelect = new Choices('#employee_id', {
            removeItemButton: true,
            searchEnabled: true,
            itemSelectText: '',
            placeholder: true,
            placeholderValue: 'Select Staff'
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

