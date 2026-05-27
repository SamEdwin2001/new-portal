@include('layouts.admin.header')

<div class="row" style=" margin: 15px;">
    <!--<div class="col-xl-12 px-5 pt-3 bg-white" >-->
        
    <!--</div>-->
    <div class="col-xl-12">
       
        <div class="card em-card" style="border-radius:16px">
             <div class="card-header d-flex justify-content-between align-items-center" style="border-radius: 16px 16px 0px 0px;">
            <h4 class="card-title mb-0">Employee List</h4>
            <a href="{{ route('admin.employees.create') }}" class="btn btn-sm btn-warning">+ Create</a>
        </div>
            <div class="card-body" >
                <table id="employeeTable" class="table table-striped table-bordered" >
                    <thead style="background: #f8f9fa;">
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
                                <td>{{ $employees->getRoleNames()->join(', ') ?? '-' }}</td>
                                <td>
                                    @php
                                        $clientIds = json_decode($employees->client_id, true) ?? [];
                                        $assignedClients = collect($clientIds)->map(fn($id) => $clients[$id] ?? null)->filter()->implode(', ');
                                    @endphp
                                    {{ $assignedClients ?: '-' }}
                                </td>
                                <td>
                                    <div class="d-flex de" style="gap:10px">
                                        <a href="{{ route('admin.employees.edit', $employees->id) }}" class="btn btn-sm" style="background:#FEDF06">Edit</a>
                                        <form action="{{ route('admin.employees.delete', $employees->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this employee?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm text-white " style="background:red">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination Controls -->
                <div class="mt-3 text-center">
                    <button id="prevPage" class="btn btn-secondary btn-sm"></button>
                    <span id="pageInfo" class="mx-2"></span>
                    <button id="nextPage" class="btn btn-secondary btn-sm"></button>
                </div>

            </div>
        </div>
    </div>
</div>

@include('layouts.admin.footer')

<style>
/*.em-card {*/
/*    margin: 38px;*/
/*    border-radius: 20px !important;*/
/*}*/
/*.em-card .card-body {*/
/*    padding: 0px !important;*/
/*    border-radius: 16px !important;*/
/*}*/
/*table > thead {*/
/*    background: #fedf06 !important;*/
/*}*/
/*.card-body {*/
/*    border-radius: 20px !important;*/
/*}*/
/*#employeeTable .de {*/
/*    gap: 10px;*/
/*}*/
/*.card-title::before {*/
/*    display: none !important;*/
/*}*/
/*.card-header.d-flex.justify-content-between.align-items-center {*/
/*    padding: 40px 8px;*/
/*    padding-bottom: 0px;*/
/*}*/


.table-striped>tbody>tr:nth-of-type(odd)>* {
       --bs-table-bg-type: white;
}
table tr td a:hover{
    color: black !important;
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

<!-- ✅ JavaScript for Pagination -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const rows = document.querySelectorAll('#employeeTable tbody tr');
        const rowsPerPage = 5;
        let currentPage = 1;
        const totalPages = Math.ceil(rows.length / rowsPerPage);

        const showPage = (page) => {
            rows.forEach((row, index) => {
                row.style.display = (index >= (page - 1) * rowsPerPage && index < page * rowsPerPage) ? '' : 'none';
            });

            document.getElementById('pageInfo').textContent = `Page ${page} of ${totalPages}`;
            document.getElementById('prevPage').disabled = (page === 1);
            document.getElementById('nextPage').disabled = (page === totalPages);
        };

        document.getElementById('prevPage').addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                showPage(currentPage);
            }
        });

        document.getElementById('nextPage').addEventListener('click', () => {
            if (currentPage < totalPages) {
                currentPage++;
                showPage(currentPage);
            }
        });

        // Initialize
        showPage(currentPage);
    });
</script>
