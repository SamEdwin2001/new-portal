@include('layouts.admin.header')

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Book Keeping / VAT Filing</h4>
            </div>
            <div class="card-body" style="overflow-x:auto;">
                <table id="vatReturnFilingTable" class="table display nowrap table-bordered table-striped" style="width:100%">
                    <thead class="bg-warning">
                        <tr>
                            <th>Client Name</th>
                            <th>Trade License</th>
                            <th>MOA</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $vatfiling)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.vatfiling.details', $vatfiling->id) }}">
                                        {{ $vatfiling->client->name ?? 'Unknown' }}
                                    </a>
                                </td>
                                <td>
                                    @php
                                        $tradeLicense = json_decode($vatfiling->trade_license, true);
                                    @endphp
                                    @if (is_array($tradeLicense))
                                    <a href="{{ route('admin.vatfiling.details', $vatfiling->id) }}">
                                        {{ $tradeLicense['text'] ?? 'N/A' }}
                                    </a>
                                    @else
                                        <span>No data available</span>
                                    @endif
                                </td>

                                <td>
                                    @php
                                        $moa = json_decode($vatfiling->moa, true);
                                    @endphp
                                    @if (is_array($moa))
                                    <a href="{{ route('admin.vatfiling.details', $vatfiling->id) }}">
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
