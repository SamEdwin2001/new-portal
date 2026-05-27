@include('layouts.admin.header')

<div class="row" style=" margin: 15px;">
    <div class="col-xl-12">
        <div class="card"  style="border-radius:16px">
            <div class="card-header" style="border-radius: 16px 16px 0px 0px;">
                <h4 class="card-title">Corporate Tax Return Filing</h4>
            </div>
            <div class="card-body" style="overflow-x:auto;">
                <table id="ctReturnFilingTable" class="table display nowrap table-bordered table-striped" style="width:100%">
                     <thead style="background: #f8f9fa;">
                        <tr>
                            <th>Client Name</th>
                            <th>Email</th>
                            <th>Mobile No</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $registration)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.ctreturnfiling.details', $registration->id) }}">
                                        {{ $registration->client->name ?? 'Unknown' }}
                                    </a>
                                </td>
                                <td>
                                    @php
                                        $tradeLicense = json_decode($registration->email, true);
                                    @endphp
                                    @if (is_array($tradeLicense))
                                    <a href="{{ route('admin.ctreturnfiling.details', $registration->id) }}">
                                        {{ $tradeLicense['text'] ?? 'N/A' }}
                                    </a>
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>

                                <td>
                                    @php
                                        $bankAddress = json_decode($registration->mobile_no, true);
                                    @endphp
                                    @if (is_array($bankAddress))
                                    <a href="{{ route('admin.ctreturnfiling.details', $registration->id) }}">
                                        {{ $bankAddress['text'] ?? 'N/A' }}
                                    </a>
                                    @else
                                        <span>No data available</span>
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

@include('layouts.admin.footer')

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
        $('#ctReturnFilingTable').DataTable({
            responsive: true,
            scrollX: true,
            autoWidth: false,
            lengthChange: true,
            pageLength: 10
        });
    });
</script>



<style>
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