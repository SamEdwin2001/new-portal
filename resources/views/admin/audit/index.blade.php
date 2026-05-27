@include('layouts.admin.header')

<div class="row" style="margin: 15px;">
    <div class="col-xl-12">
        <div class="card" style="border-radius:16px">
            <div class="card-header" style="border-radius: 16px 16px 0px 0px;">
                <h4 class="card-title">Audit</h4>
            </div>
            <div class="card-body" style="overflow-x:auto;">
                <table id="vatReturnFilingTable" class="table display nowrap table-bordered table-striped" style="width:100%">
                        <thead style="background: #f8f9fa;">
                        <tr>
                            <th>Client Name</th>
                            <th>Trade License</th>
                            <th>MOA</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $audit)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.audit.details', $audit->id) }}">
                                        {{ $audit->client->name ?? 'Unknown' }}
                                    </a>
                                </td>
                                <td>
                                    @php
                                        $tradeLicense = json_decode($audit->trade_license, true);
                                    @endphp
                                    @if (is_array($tradeLicense))
                                    <a href="{{ route('admin.audit.details', $audit->id) }}">
                                        {{ $tradeLicense['text'] ?? 'N/A' }}
                                    </a>
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>

                                <td>
                                    @php
                                        $moa = json_decode($audit->moa, true);
                                    @endphp
                                    @if (is_array($moa))
                                    <a href="{{ route('admin.audit.details', $audit->id) }}">
                                        {{ $moa['text'] ?? 'N/A' }}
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
        $('#vatReturnFilingTable').DataTable({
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
